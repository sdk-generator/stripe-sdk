<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components;

/**
 * issuing_card_config_param
 */
final class IssuingCardDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\IssuingCard\CardFeaturesDTO $features;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
