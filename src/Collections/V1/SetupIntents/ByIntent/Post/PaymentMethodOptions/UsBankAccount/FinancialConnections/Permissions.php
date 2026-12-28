<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissions;
use \TypedArray\TypedMap;

final class Permissions extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissions $type;
}
