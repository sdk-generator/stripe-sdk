<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * restrictions_params
 *
 * Settings that restrict the usage of a payment link.
 */
final class ByPaymentLinkRestrictionsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'completed_sessions',
    ];

    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions\CompletedSessionsDTO $completed_sessions;
}
