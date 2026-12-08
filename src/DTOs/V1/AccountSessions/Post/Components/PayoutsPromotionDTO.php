<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components;

/**
 * instant_payouts_promotion_config_param
 */
final class PayoutsPromotionDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'enabled',
    ];

    public bool $enabled;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\InstantPayoutsPromotion\PromotionFeaturesDTO $features;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'enabled' => is_bool($value) ? $this->enabled = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
