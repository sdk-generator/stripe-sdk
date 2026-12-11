<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ConsentCollection;

/**
 * payment_method_reuse_agreement_params
 */
final class ReuseAgreementDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'position',
    ];

    public \StripeSDK\Enums\PositionEnum $position;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'position' => is_string($value) ? $this->position = \StripeSDK\Enums\PositionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
