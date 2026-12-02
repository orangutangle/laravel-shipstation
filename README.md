# mootpoint/laravel-shipstation

Laravel 12 wrapper for [compwright/shipstation-php](https://github.com/compwright/shipstation-php).

## Configuration

Publish the config file, then set the ShipStation credentials:

```bash
php artisan vendor:publish --tag=shipstation-config
```

`SS_KEY` and `SS_SECRET` are the V1 API key and secret. `SS_PARTNER_KEY` is optional. `SS_V2_KEY` is the V2 API key used for shipping and inventory.

## Usage

```php
use Mootpoint\LaravelShipStation\Facades\ShipStation;

$order = ShipStation::v1()->order->getById($orderId);

$levels = ShipStation::v2()->inventory->list(['sku' => 'SKU-1']);
$warehouses = ShipStation::v2()->inventoryWarehouses->listAll();
$locations = ShipStation::v2()->inventoryLocations->listAll();
```

`LegacyApiCollection` and `ShippingApiCollection` can also be injected from the container.
