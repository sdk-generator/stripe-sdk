<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post;

/**
 * ship_from_details
 *
 * Details about the address from which the goods are being shipped.
 */
final class FromDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'address',
    ];

    public \StripeSDK\DTOs\V1\Tax\Calculations\Post\ShipFromDetails\DetailsAddressDTO $address;
}
