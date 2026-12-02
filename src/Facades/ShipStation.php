<?php

declare(strict_types=1);

namespace Mootpoint\LaravelShipStation\Facades;

use Compwright\ShipstationPhp\V1\LegacyApiCollection;
use Compwright\ShipstationPhp\V2\ShippingApiCollection;
use Illuminate\Support\Facades\Facade;

class ShipStation extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ShippingApiCollection::class;
    }

    public static function v1(): LegacyApiCollection
    {
        return app(LegacyApiCollection::class);
    }

    public static function v2(): ShippingApiCollection
    {
        return app(ShippingApiCollection::class);
    }
}
