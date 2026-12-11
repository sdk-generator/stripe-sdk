<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

/**
 * authentication_exemption_specs
 */
final class AuthenticationExemptionDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'claimed_by',
        'type',
    ];

    public \StripeSDK\Enums\ClaimedByEnum $claimed_by;
    public \StripeSDK\Enums\Type\AuthenticationExemptionEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'claimed_by' => is_string($value) ? $this->claimed_by = \StripeSDK\Enums\ClaimedByEnum::from($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\AuthenticationExemptionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
