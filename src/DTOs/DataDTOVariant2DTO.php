<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * client_key_param
 *
 * This hash contains details about the Mandate to create
 */
final class DataDTOVariant2DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\MandateDataDTOVariant2\CustomerAcceptanceDTO $customer_acceptance;
}
