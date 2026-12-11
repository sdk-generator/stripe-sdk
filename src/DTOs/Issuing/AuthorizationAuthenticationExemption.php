<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

/**
 * IssuingAuthorizationAuthenticationExemption
 */
final class AuthorizationAuthenticationExemption extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'claimed_by',
        'type',
    ];

    /**
     * The entity that requested the exemption, either the acquiring merchant or the Issuing user.
     */
    public \StripeSDK\Enums\ClaimedByEnum $claimed_by;
    /**
     * The specific exemption claimed for this authorization.
     */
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
