<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

class ValidateSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response
     *
     * @throws \Illuminate\Routing\Exceptions\InvalidSignatureException
     */
    public function handle($request, Closure $next)
    {
        if ($this->hasValidSignature($request)) {
            return $next($request);
        }

        throw new InvalidSignatureException;
    }

    /**
     * Determine if the given request has a valid signature.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  bool  $absolute
     * @return bool
     */
    public function hasValidSignature(Request $request, $absolute = true)
    {
        return $this->hasCorrectSignature($request, $absolute)
        && $this->signatureHasNotExpired($request);
    }

    /**
     * Determine if the signature from the given request matches the URL.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  bool  $absolute
     * @return bool
     */
    public function hasCorrectSignature(Request $request, $absolute = true)
    {
        $urls = $absolute ? [$request->url(), $this->getAppUrl($request)] : ['/' . $request->path()];

        $query = Arr::query(
            Arr::only($request->query(), ['company_id'])
        ) . Arr::query(
            Arr::only($request->query(), ['expires'])
        );

        foreach ($urls as $url) {
            $signature = hash_hmac('sha256', rtrim($url . '?' . $query, '?'), config('app.key'));

            if (hash_equals($signature, (string) $request->query('signature', ''))) {
                return true;
            }
        }

        return false;
    }

    /**
     * The address of the same page under APP_URL, which the links made in the queue are signed
     * with. The site may be opened with another one, like https or without www.
     */
    protected function getAppUrl(Request $request): string
    {
        return rtrim(rtrim((string) config('app.url'), '/') . $request->getPathInfo(), '/');
    }

    /**
     * Determine if the expires timestamp from the given request is not from the past.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    public function signatureHasNotExpired(Request $request)
    {
        $expires = $request->query('expires');

        // No expiry parameter: URL is permanently valid (intentional design for shared invoice links)
        if ($expires === null) {
            return true;
        }

        // Cast to int so expires=0 (epoch/falsy) is correctly treated as a past timestamp
        return Carbon::now()->getTimestamp() <= (int) $expires;
    }
}
