<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPermissions;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions extends TypedMap
{
    protected FinancialConnectionsPermissions $type;
}
