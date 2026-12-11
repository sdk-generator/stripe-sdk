<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * shipping_address_collection_params
 *
 * Configuration for collecting the customer's shipping address.
 */
final class AddressCollectionDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'allowed_countries',
    ];

    public \StripeSDK\Collections\AllowedCountriesEnumArray $allowed_countries;
}
