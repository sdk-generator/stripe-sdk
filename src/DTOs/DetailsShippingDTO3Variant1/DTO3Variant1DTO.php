<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\DetailsShippingDTO3Variant1;

/**
 * amount_details_shipping_param
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\DetailsShippingDTO3Variant1\DetailsShippingDTO3Variant1AmountDTO $amount;
    public \StripeSDK\DTOs\DetailsShippingDTO3Variant1\PostalCodeDTO $from_postal_code;
    public \StripeSDK\DTOs\DetailsShippingDTO3Variant1\AnyOfToPostalCode\PostalCodeDTO $to_postal_code;
}
