<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post;

/**
 * limits_params
 *
 * Settings for configuring Session-specific limits.
 */
final class SessionsLimitsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'accounts',
    ];

    public \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\Limits\LimitsAccountsDTO $accounts;
}
