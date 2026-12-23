<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPermissions;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions extends TypedMap
{
    protected FinancialConnectionsPermissions $type;
}
