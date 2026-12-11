<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\VerificationData;

/**
 * three_d_secure_specs
 */
final class DSecureDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'result',
    ];

    public \StripeSDK\Enums\Result\AuthorizationThreeDSecureEnum $result;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'result' => is_string($value) ? $this->result = \StripeSDK\Enums\Result\AuthorizationThreeDSecureEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
