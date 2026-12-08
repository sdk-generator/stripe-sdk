<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkAccountSessions\Post;

/**
 * limits_params
 *
 * Settings for configuring Session-specific limits.
 */
final class LinkAccountSessionsLimitsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'accounts',
    ];

    public \StripeSDK\DTOs\V1\LinkAccountSessions\Post\Limits\LimitsAccountsDTO $accounts;
}
