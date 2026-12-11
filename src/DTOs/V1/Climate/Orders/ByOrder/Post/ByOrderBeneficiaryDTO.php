<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post;

/**
 * beneficiary_params
 *
 * Publicly sharable reference for the end beneficiary of carbon removal. Assumed to be the Stripe account if not set.
 */
final class ByOrderBeneficiaryDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'public_name',
    ];

    protected const array VALIDATION = [
        'public_name' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $public_name {
        set {
            $this->assigning('public_name', $value);
            $this->public_name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'public_name' => $value === '' ? $this->public_name = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->public_name = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
