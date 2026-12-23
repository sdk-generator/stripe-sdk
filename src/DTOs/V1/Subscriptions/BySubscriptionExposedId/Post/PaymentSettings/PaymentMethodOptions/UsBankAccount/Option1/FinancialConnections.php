<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption0afe179578b35b89,
    PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption62c6a1e86cd1c096
};
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections\Filters;

final class FinancialConnections extends DTO
{
    public Filters $filters;

    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption0afe179578b35b89 $permissions;

    public PostSubscriptionsSubscriptionExposedIdBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption62c6a1e86cd1c096 $prefetch;
}
