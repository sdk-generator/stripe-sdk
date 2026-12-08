<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\BankAccountDTO14Variant1;

/**
 * invoice_linked_account_options_param
 */
final class FinancialConnectionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\BankAccountDTO14Variant1\FinancialConnections\ConnectionsFiltersDTO $filters;
    public \StripeSDK\Collections\BankAccountDTO14Variant1\FinancialConnections\ConnectionsPermissionsCollection $permissions;
    public \StripeSDK\Collections\BankAccountDTO14Variant1\FinancialConnections\ConnectionsPrefetchCollection $prefetch;
}
