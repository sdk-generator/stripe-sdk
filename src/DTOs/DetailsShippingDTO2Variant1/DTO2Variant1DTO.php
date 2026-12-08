<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\DetailsShippingDTO2Variant1;

/**
 * amount_details_shipping_param
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\DetailsShippingDTO2Variant1\DetailsShippingDTO2Variant1AmountDTO $amount;
    public \StripeSDK\DTOs\DetailsShippingDTO2Variant1\PostalCodeDTO $from_postal_code;
    public \StripeSDK\DTOs\DetailsShippingDTO2Variant1\AnyOfToPostalCode\PostalCodeDTO $to_postal_code;
}
