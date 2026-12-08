<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AmountDetailsDTO2Variant1ShippingDTOVariant1;

/**
 * amount_details_shipping_param
 */
final class ShippingDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1ShippingDTOVariant1\AmountDetailsDTO2Variant1ShippingDTOVariant1AmountDTO $amount;
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1ShippingDTOVariant1\PostalCodeDTO $from_postal_code;
    public \StripeSDK\DTOs\AmountDetailsDTO2Variant1ShippingDTOVariant1\AnyOfToPostalCode\PostalCodeDTO $to_postal_code;
}
