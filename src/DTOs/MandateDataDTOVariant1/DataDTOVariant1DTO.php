<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\MandateDataDTOVariant1;

/**
 * secret_key_param
 */
final class DataDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\MandateDataDTOVariant1\CustomerAcceptanceDTO $customer_acceptance;
}
