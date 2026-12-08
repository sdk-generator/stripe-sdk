<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\AddressCollectionDTOVariant1;

/**
 * shipping_address_collection_params
 */
final class CollectionDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'allowed_countries',
    ];

    public \StripeSDK\Collections\AddressCollectionDTOVariant1\AllowedCountriesCollection $allowed_countries;
}
