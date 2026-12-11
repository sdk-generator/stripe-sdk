<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * client_key_param
 *
 * This hash contains details about the Mandate to create
 */
final class DTO2Variant2DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\MandateDataDTO2Variant2\CustomerAcceptanceDTO $customer_acceptance;
}
