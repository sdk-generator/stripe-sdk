<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions\Post\Components\MobilePaymentElement;

/**
 * features_param
 */
final class ElementFeaturesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\AllowRedisplayEnumArray $payment_method_allow_redisplay_filters;
    public \StripeSDK\Enums\Status\ResourcePayoutsEnum $payment_method_redisplay;
    public \StripeSDK\Enums\Status\ResourcePayoutsEnum $payment_method_remove;
    public \StripeSDK\Enums\Status\ResourcePayoutsEnum $payment_method_save;
    public \StripeSDK\Enums\AllowRedisplayEnum $payment_method_save_allow_redisplay_override;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payment_method_redisplay' => is_string($value) ? $this->payment_method_redisplay = \StripeSDK\Enums\Status\ResourcePayoutsEnum::from($value) : parent::assignMember($name, $value),
            'payment_method_remove' => is_string($value) ? $this->payment_method_remove = \StripeSDK\Enums\Status\ResourcePayoutsEnum::from($value) : parent::assignMember($name, $value),
            'payment_method_save' => is_string($value) ? $this->payment_method_save = \StripeSDK\Enums\Status\ResourcePayoutsEnum::from($value) : parent::assignMember($name, $value),
            'payment_method_save_allow_redisplay_override' => is_string($value) ? $this->payment_method_save_allow_redisplay_override = \StripeSDK\Enums\AllowRedisplayEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
