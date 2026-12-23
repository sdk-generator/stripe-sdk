<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostCheckoutSessionsSessionBodyLineItemsItemPriceDataProductData extends DTO
{
    #[Length(max: 40000)]
    public string $description;

    public StringMap $images;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $tax_code;

    public PostCheckoutSessionsSessionBodyLineItemsItemPriceDataProductDataTaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;
}
