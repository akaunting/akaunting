<?php

namespace App\Http\Controllers\Auth;

use App\Abstracts\Http\Controller;
use App\Events\Common\CompanySwitched;
use App\Http\Requests\Auth\DefaultCompany as DefaultCompanyRequest;
use App\Jobs\Auth\UpdateDefaultCompany;
use App\Jobs\Auth\UpdateLastOpenedCompany;
use App\Models\Setting\Setting;
use App\Traits\Users;
use App\Utilities\Date;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Companies extends Controller
{
    use Users;

    /**
     * The settings shown for a company. The page comes before the company is opened,
     * so nothing about its records is here.
     *
     * @var array
     */
    protected $settings = [
        'company.name',
        'company.logo',
        'company.country',
        'company.tax_number',
        'default.currency',
        'wizard.completed',
    ];

    /**
     * More companies than this are paginated and searched on the server.
     *
     * @var int
     */
    protected $limit = 100;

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

        $companies = $this->getCompanies($search);

        // The company that could not be opened, see open()
        $unfinished = $this->getCompany((int) session('unfinished_company_id'));

        // Nothing to choose from
        if ($search === '' && $companies->total() === 1 && ! $unfinished) {
            return redirect()->route('companies.open', ['company_id' => $companies->first()->id]);
        }

        // The company the user is switching from
        $current = $this->getCompany((int) $request->query('from'));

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
            'unfinished'    => $unfinished,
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

        // The wizard can not be opened without this permission, so the page says who can finish it
        if ($is_unfinished && $user->cannot('read-common-companies')) {
            return redirect()
                ->route('auth.companies.index', array_filter(['from' => $old_company_id]))
                ->with('unfinished_company_id', $company->id);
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
            $company = $this->getCompany((int) $response['data']->default_company_id);

            $response['message'] = $company
                ? trans('auth.companies.default_updated', ['company' => $company->name])
                : trans('auth.companies.default_removed');
        }

        $response['data'] = null;

        return response()->json($response);
    }

    protected function getCompanies($search)
    {
        $user = user();

        return $user->withoutEvents(function () use ($user, $search) {
            $query = $this->getCompanyQuery();

            if ($search !== '') {
                $query->whereIn('companies.id', Setting::allCompanies()
                    ->select('company_id')
                    ->whereIn('key', ['company.name', 'company.tax_number'])
                    ->where('value', 'like', '%' . $search . '%')
                );
            }

            $grammar = $query->getQuery()->getGrammar();

            // The last opened first, then the default company and the others by name
            $query->orderByRaw($grammar->wrap('user_companies.last_opened_at') . ' is null')
                ->orderByDesc('user_companies.last_opened_at')
                ->orderByRaw($grammar->wrap('companies.id') . ' = ? desc', [(int) $user->default_company_id])
                ->orderBy(Setting::allCompanies()
                    ->select('value')
                    ->whereColumn('settings.company_id', 'companies.id')
                    ->where('key', 'company.name')
                    ->limit(1)
                );

            return $query->paginate($this->limit)->through(function ($company) {
                return $this->setCompanyAttributes($company);
            });
        });
    }

    protected function getCompany($id)
    {
        if (empty($id)) {
            return null;
        }

        return user()->withoutEvents(function () use ($id) {
            $company = $this->getCompanyQuery()->where('companies.id', $id)->first();

            return $company ? $this->setCompanyAttributes($company) : null;
        });
    }

    /**
     * The retrieved event of the companies loads all the settings of each one with a query,
     * so it runs without the events and the settings needed are loaded together.
     */
    protected function getCompanyQuery()
    {
        return user()->companies()->withPivot('last_opened_at')->enabled()->with(['settings' => function ($query) {
            $query->allCompanies()->whereIn('key', $this->settings);
        }]);
    }

    protected function setCompanyAttributes($company)
    {
        $company->setCommonSettingsAsAttributes();

        $last_opened_at = $company->pivot->last_opened_at;

        $company->setAttribute('last_opened_at', $last_opened_at ? Date::parse($last_opened_at, 'UTC') : null);
        $company->setAttribute('wizard_completed', (bool) $company->settings->firstWhere('key', 'wizard.completed')?->value);

        return $company;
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
