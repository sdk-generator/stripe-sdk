<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount;

/**
 * invoice_linked_account_options_param
 */
final class FinancialConnectionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\FinancialConnections\ConnectionsFiltersDTO $filters;
    public \StripeSDK\Collections\PermissionsEnumArray $permissions;
    public \StripeSDK\Collections\PrefetchEnumArray $prefetch;
}
