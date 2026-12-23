<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions,
    PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch
};
use \StripeSDK\DTOs\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions $permissions;

    public PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPrefetch $prefetch;
}
