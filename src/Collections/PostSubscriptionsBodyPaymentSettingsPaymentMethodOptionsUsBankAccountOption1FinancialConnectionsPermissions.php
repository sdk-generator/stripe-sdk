<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Subscriptions\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnectionsPermissions;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions extends TypedCollection
{
    protected FinancialConnectionsPermissions $type;
}
