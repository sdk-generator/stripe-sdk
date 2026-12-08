<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MandateDataDTO3Variant1;

/**
 * secret_key_param
 */
final class DTO3Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\MandateDataDTO3Variant1\CustomerAcceptanceDTO $customer_acceptance;
}
