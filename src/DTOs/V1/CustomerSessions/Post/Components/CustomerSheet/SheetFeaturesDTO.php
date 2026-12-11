<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\CustomerSheet;

/**
 * features_param
 */
final class SheetFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\AllowRedisplayEnumArray $payment_method_allow_redisplay_filters;
    public \StripeSDK\Enums\Status\ResourcePayoutsEnum $payment_method_remove;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payment_method_remove' => is_string($value) ? $this->payment_method_remove = \StripeSDK\Enums\Status\ResourcePayoutsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
