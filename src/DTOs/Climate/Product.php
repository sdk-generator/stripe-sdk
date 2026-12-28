<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Climate;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Climate\SupplierArray;
use \StripeSDK\Collections\Climate\Product\CurrentPricesPerMetricTon;

final class Product extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public CurrentPricesPerMetricTon $current_prices_per_metric_ton;

    public ?int $delivery_year;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public string $metric_tons_available;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'climate.product';

    #[Required]
    public SupplierArray $suppliers;
}
