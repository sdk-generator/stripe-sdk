<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

/**
 * account_groups_specs
 *
 * A hash of account group type to tokens. These are account groups this account should be added to.
 */
final class ByAccountGroupsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'payments_pricing' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $payments_pricing {
        set {
            $this->assigning('payments_pricing', $value);
            $this->payments_pricing = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'payments_pricing' => $value === '' ? $this->payments_pricing = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->payments_pricing = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
