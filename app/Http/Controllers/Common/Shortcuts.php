<?php

namespace App\Http\Controllers\Common;

use App\Abstracts\Http\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Shortcuts extends Controller
{
    /**
     * Open the page of a shortcut of the installed app. The manifest is the same for everyone,
     * so its addresses have no company and it is found here.
     *
     * Nothing is shown here, the permission is checked by the page it redirects to.
     *
     * @param  Request  $request
     * @param  string   $page  The name of the route, given in routes/web.php
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function open(Request $request, string $page)
    {
        $user = user();

        if ($user->isCustomer()) {
            return redirect($user->getLandingPageOfUser());
        }

        $company = $this->getLastCompanyOfUser($request) ?: $user->getFirstCompanyOfUser();

        if (empty($company)) {
            return redirect($user->getLandingPageOfUser());
        }

        return redirect()->route($page, ['company_id' => $company->id] + $request->only('type', 'utm_source'));
    }

    /**
     * Get the company of the last page the user opened, if they can still open it.
     */
    protected function getLastCompanyOfUser(Request $request)
    {
        $path = Str::after((string) $request->session()->previousUrl(), url('/') . '/');

        $company_id = (int) $path;

        if (empty($company_id)) {
            return null;
        }

        $user = user();

        return $user->withoutEvents(function () use ($user, $company_id) {
            return $user->companies()->enabled()->where('companies.id', $company_id)->first();
        });
    }
}
