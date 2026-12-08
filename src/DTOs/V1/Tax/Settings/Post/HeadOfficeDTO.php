<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings\Post;

/**
 * head_office_param
 *
 * The place where your business is located.
 */
final class HeadOfficeDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'address',
    ];

    public \StripeSDK\DTOs\V1\Tax\Settings\Post\HeadOffice\OfficeAddressDTO $address;
}
