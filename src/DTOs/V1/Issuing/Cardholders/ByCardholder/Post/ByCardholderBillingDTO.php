<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

/**
 * billing_specs
 *
 * The cardholder's billing address.
 */
final class ByCardholderBillingDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'address',
    ];

    public \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Billing\BillingAddressDTO $address;
}
