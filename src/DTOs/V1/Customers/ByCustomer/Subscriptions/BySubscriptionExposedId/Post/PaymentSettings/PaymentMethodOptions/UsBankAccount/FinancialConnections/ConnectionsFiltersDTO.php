<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\FinancialConnections;

/**
 * invoice_linked_account_options_filters_param
 */
final class ConnectionsFiltersDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\AccountType\BankAccountEnumArray $account_subcategories;
}
