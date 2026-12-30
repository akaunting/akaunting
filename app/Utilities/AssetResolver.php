<?php

namespace App\Utilities;

use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Gives the address of the static files, wherever the web root of the installation is.
 *
 * On shared hosting the web root is the folder of the application, so the files of the core are
 * under public/. Where it is the public folder itself, like on Laravel Cloud, that part has to go,
 * which ASSET_PREFIX= in the .env file does.
 */
class AssetResolver
{
    /**
     * The address of a file in the public folder, like img/user.svg.
     */
    public static function asset(string $path, bool $secure = false): string
    {
        if (url()->isValidUrl($path)) {
            return $path;
        }

        // The addresses written before this class start with public/, which is the prefix itself
        $path = preg_replace('~^/*public/+~', '', $path);

        return static::resolve(trim((string) config('app.asset_prefix'), '/') . '/' . ltrim($path, '/'), $secure);
    }

    /**
     * The address of a file in the Resources/assets folder of a module, like js/items.min.js.
     *
     * The modules are next to the public folder, not in it, so the prefix is not for them.
     */
    public static function module(string $alias, string $path): string
    {
        if (! preg_match('/^[a-z0-9]+([-_][a-z0-9]+)*$/i', $alias)) {
            throw new InvalidArgumentException('Invalid module alias: ' . $alias);
        }

        $folder = 'modules/' . Str::studly($alias) . '/Resources/assets/';

        // Some modules give the whole path of their file, which has the folder already
        return static::resolve($folder . ltrim(Str::after($path, $folder), '/'));
    }

    protected static function resolve(string $path, bool $secure = false): string
    {
        $address = asset($path);

        if (! $secure) {
            return $address;
        }

        // The secure_asset() of Laravel leaves ./ and http:// in ASSET_URL as they are
        return Str::startsWith($address, 'http')
                ? preg_replace('~^http://~', 'https://', $address)
                : url()->assetFrom(null, $path, true);
    }
}
