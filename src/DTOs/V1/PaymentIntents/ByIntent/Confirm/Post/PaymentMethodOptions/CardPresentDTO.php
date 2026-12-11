<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class CardPresentDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\CaptureMethod\CardPresentEnum $capture_method;
    public bool $request_extended_authorization;
    public bool $request_incremental_authorization_support;
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\PresentRoutingDTO $routing;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'capture_method' => is_string($value) ? $this->capture_method = \StripeSDK\Enums\CaptureMethod\CardPresentEnum::from($value) : parent::assignMember($name, $value),
            'request_extended_authorization' => is_bool($value) ? $this->request_extended_authorization = $value : parent::assignMember($name, $value),
            'request_incremental_authorization_support' => is_bool($value) ? $this->request_incremental_authorization_support = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
