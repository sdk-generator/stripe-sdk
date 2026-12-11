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

    public int|\SDKGenerator\Runtime\Clear $accounts;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'accounts' => $value === '' ? $this->accounts = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->accounts = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
