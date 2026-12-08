<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * The pages print the {{ of the values with a zero width space in between, so Vue does not read them,
 * see escape_vue(). The forms send the values back as they read them on the page, so the braces are
 * put together again before the values are saved.
 */
class RemoveVueEscape extends TransformsRequest
{
    /**
     * The names of the attributes that are left as they are sent, as they are not printed on the pages.
     *
     * @var array
     */
    protected $except = [
        'password',
        'password_confirmation',
    ];

    /**
     * Transform the given value.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     */
    protected function transform($key, $value)
    {
        if (! is_string($value) || in_array($key, $this->except, true)) {
            return $value;
        }

        return str_replace("{\u{200B}{", '{{', $value);
    }
}
