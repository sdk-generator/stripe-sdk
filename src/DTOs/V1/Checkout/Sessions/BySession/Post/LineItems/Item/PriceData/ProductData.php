<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item\PriceData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItems\Item\PriceData\ProductData\TaxDetails;

final class ProductData extends DTO
{
    #[Length(max: 40000)]
    public string $description;

    public StringMap $images;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $tax_code;

    public TaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;
}
