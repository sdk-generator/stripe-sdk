<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BankAccountDTO20Variant1;

/**
 * linked_account_options_param
 */
final class FinancialConnectionsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'return_url' => [
            'maxLength' => 5000,
        ],
    ];

    public \StripeSDK\DTOs\BankAccountDTO20Variant1\FinancialConnections\ConnectionsFiltersDTO $filters;
    public \StripeSDK\Collections\BankAccountDTO20Variant1\FinancialConnections\ConnectionsPermissionsCollection $permissions;
    public \StripeSDK\Collections\BankAccountDTO20Variant1\FinancialConnections\ConnectionsPrefetchCollection $prefetch;
    public string $return_url {
        set {
            $this->assigning('return_url', $value);
            $this->return_url = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'return_url' => is_string($value) ? $this->return_url = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
