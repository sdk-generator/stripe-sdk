<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

/**
 * linked_account_options_filters_param
 */
final class ConnectionsFiltersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\AccountType\BankAccountEnumArray $account_subcategories;
}
