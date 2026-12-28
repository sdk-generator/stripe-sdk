<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Tax\Calculations\Post\LineItems;
use \StripeSDK\DTOs\V1\Tax\Calculations\Post\{CustomerDetails, ShipFromDetails, ShippingCost};

final class Post extends DTO
{
    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    public CustomerDetails $customer_details;

    public StringMap $expand;

    #[Required]
    public LineItems $line_items;

    public ShipFromDetails $ship_from_details;

    public ShippingCost $shipping_cost;

    public int $tax_date;
}
