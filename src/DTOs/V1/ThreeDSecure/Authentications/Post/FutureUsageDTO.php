<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

/**
 * future_usage
 *
 * Contains information about future usage of this 3DS Authentication
 */
final class FutureUsageDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage\UsageInstallmentDTO $installment;
    public \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\FutureUsage\UsageRecurringDTO $recurring;
    public \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FutureUsage\UsageTypeEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\V1\ThreeDSecure\Authentications\Post\FutureUsage\UsageTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
