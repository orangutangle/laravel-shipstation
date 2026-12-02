<?php

declare(strict_types=1);

namespace Mootpoint\LaravelShipStation;

use Compwright\ShipstationPhp\ShipstationApiFactory;
use Compwright\ShipstationPhp\V1\LegacyApiCollection;
use Compwright\ShipstationPhp\V2\ShippingApiCollection;
use Illuminate\Support\ServiceProvider;

class ShipStationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/shipstation.php', 'shipstation');

        $this->app->singleton(LegacyApiCollection::class, function () {
            $partnerKey = config('shipstation.v1.partner_key');

            return (new ShipstationApiFactory())->legacyApi(
                (string) config('shipstation.v1.key'),
                (string) config('shipstation.v1.secret'),
                is_string($partnerKey) && $partnerKey !== '' ? $partnerKey : null,
            );
        });

        $this->app->singleton(ShippingApiCollection::class, function () {
            return (new ShipstationApiFactory())->shippingApi(
                (string) config('shipstation.v2.key')
            );
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/shipstation.php' => config_path('shipstation.php'),
            ], 'shipstation-config');
        }
    }
}
