<?php

namespace App\Http\Controllers\Auth;

use App\Abstracts\Http\Controller;
use App\Events\Common\CompanySwitched;
use App\Http\Requests\Auth\DefaultCompany as DefaultCompanyRequest;
use App\Jobs\Auth\UpdateDefaultCompany;
use App\Jobs\Auth\UpdateLastOpenedCompany;
use App\Traits\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Companies extends Controller
{
    use Users;

    public function __construct()
    {
        // No permission checks: the users, portal customers too, only open the companies they are in
    }

    /**
     * Display the companies the user can open, on login and to switch from another one.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = user();

        $lost_default = $user->default_company_id && ! $this->isEnabledUserCompany($user->default_company_id);

        if ($lost_default) {
            $this->dispatch(new UpdateDefaultCompany($user, ['default_company_id' => null]));
        }

        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $companies = $this->getCompaniesOfUser($search);

        // Why the last company could not be opened, see open()
        $not_opened = session('company_not_opened');

        // Nothing to choose from
        if ($search === '' && $companies->total() === 1 && ! $not_opened) {
            return redirect()->route('companies.open', ['company_id' => $companies->first()->id]);
        }

        // The company the user is switching from
        $current = $this->getCompanyOfUser((int) $request->query('from'));

        // The last one opened is on top, or the one before it when switching from that one
        $last = ($search === '' && $companies->onFirstPage())
            ? $companies->first(fn ($company) => $company->last_opened_at && $company->id !== $current?->id)
            : null;

        return view('auth.companies.index', [
            'companies'     => $companies->appends(array_filter(['from' => $current?->id, 'search' => $search])),
            'current'       => $current,
            'last'          => $last,
            'back_url'      => $current ? $this->getBackUrl($current) : null,
            'search'        => $search,
            'lost_default'  => $lost_default,
            'not_opened'    => $not_opened,
        ]);
    }

    /**
     * Open the company, already identified by the middleware, on the landing page of the user.
     *
     * @return \Illuminate\Http\Response
     */
    public function open(Request $request)
    {
        $user = user();
        $company = company();

        // This page only redirects, so the messages are for the next one
        session()->keep('flash_notification');

        if (! $company->enabled) {
            return redirect()->route('auth.companies.index');
        }

        $old_company_id = (int) $request->query('from');

        $is_unfinished = ! $user->isCustomer() && ! setting('wizard.completed', false);

        $not_opened = match (true) {
            // The portal shows the records of the contact
            $user->isCustomer() && $user->contact()->doesntExist() => 'no_contact',
            // The wizard can not be opened without this permission, so the page says who can finish it
            $is_unfinished && $user->cannot('read-common-companies') => 'wizard_unfinished',
            default => null,
        };

        if ($not_opened) {
            return redirect()
                ->route('auth.companies.index', array_filter(['from' => $old_company_id]))
                ->with('company_not_opened', trans('auth.companies.' . $not_opened, ['company' => $company->name]));
        }

        // With ajaxDispatch, so the company opens even if this can not be saved
        $this->ajaxDispatch(new UpdateLastOpenedCompany($user, ['company_id' => $company->id]));

        session(['dashboard_id' => $user->dashboards()->enabled()->pluck('id')->first()]);

        if ($old_company_id && $old_company_id !== $company->id && $this->isUserCompany($old_company_id)) {
            event(new CompanySwitched($company, $old_company_id));
        }

        // Check wizard
        if ($is_unfinished) {
            return redirect()->route('wizard.edit', ['company_id' => $company->id]);
        }

        return redirect($user->getLandingPageOfUser());
    }

    /**
     * Set or remove the company opened on login.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function default(DefaultCompanyRequest $request)
    {
        $response = $this->ajaxDispatch(new UpdateDefaultCompany(user(), $request));

        if ($response['success']) {
            $company = $this->getCompanyOfUser((int) $response['data']->default_company_id);

            $response['message'] = $company
                ? trans('auth.companies.default_updated', ['company' => $company->name])
                : trans('auth.companies.default_removed');
        }

        $response['data'] = null;

        return response()->json($response);
    }

    /**
     * The page the user came from if it is of the company they are switching from
     */
    protected function getBackUrl($company)
    {
        $previous = url()->previous();
        $company_url = url('/' . $company->id);

        if ($previous === $company_url || Str::startsWith($previous, [$company_url . '/', $company_url . '?'])) {
            return $previous;
        }

        return route('companies.open', ['company_id' => $company->id]);
    }
}
