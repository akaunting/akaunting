<?php

namespace Tests\Unit\Providers;

use App\Providers\Route;
use Illuminate\Cache\RateLimiter as Limiter;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Mechanisms\HandleRequests\HandleRequests;
use Tests\CreatesApplication;

class RouteTest extends TestCase
{
    use CreatesApplication;

    public function testItShouldCacheTheRoutesAndKeepTheLivewireOneOfTheCompany(): void
    {
        $router = $this->app['router'];

        // Throws an exception if two routes have the same name, like php artisan route:cache
        $router->setCompiledRoutes($router->getRoutes()->compile());

        $this->assertSame('{company_id}/livewire/update', (new HandleRequests)->getUpdateRoute()->uri());
    }

    public function testItShouldLimitTheLoginsWithoutReadingTheRouteFiles(): void
    {
        RateLimiter::swap(new Limiter($this->app['cache']->store()));

        (new Route($this->app))->boot();

        $this->assertNotNull(RateLimiter::limiter('login'));
        $this->assertNotNull(RateLimiter::limiter('forgot'));
        $this->assertNotNull(RateLimiter::limiter('api'));
    }
}
