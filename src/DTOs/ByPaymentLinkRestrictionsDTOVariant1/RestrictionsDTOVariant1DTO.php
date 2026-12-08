<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\ByPaymentLinkRestrictionsDTOVariant1;

/**
 * restrictions_params
 */
final class RestrictionsDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'completed_sessions',
    ];

    public \StripeSDK\DTOs\ByPaymentLinkRestrictionsDTOVariant1\CompletedSessionsDTO $completed_sessions;
}
