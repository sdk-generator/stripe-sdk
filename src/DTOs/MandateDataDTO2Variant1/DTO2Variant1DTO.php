<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MandateDataDTO2Variant1;

/**
 * secret_key_param
 */
final class DTO2Variant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\MandateDataDTO2Variant1\CustomerAcceptanceDTO $customer_acceptance;
}
