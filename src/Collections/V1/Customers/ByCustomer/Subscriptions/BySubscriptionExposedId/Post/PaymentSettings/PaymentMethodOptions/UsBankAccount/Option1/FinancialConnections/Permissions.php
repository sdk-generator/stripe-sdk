<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissions;
use \TypedArray\TypedCollection;

final class Permissions extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissions $type;
}
