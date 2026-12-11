<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

/**
 * param
 */
final class NaverPayDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Funding\NaverPayEnum $funding;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'funding' => is_string($value) ? $this->funding = \StripeSDK\Enums\Funding\NaverPayEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
