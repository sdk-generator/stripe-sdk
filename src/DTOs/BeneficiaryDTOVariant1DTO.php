<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * beneficiary_params
 */
final class BeneficiaryDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'public_name',
    ];

    public \StripeSDK\DTOs\ByOrderBeneficiaryDTOVariant1\PublicNameDTO $public_name;
}
