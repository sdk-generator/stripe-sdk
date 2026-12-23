<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount\FinancialConnectionsPermissions;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions extends TypedMap
{
    protected FinancialConnectionsPermissions $type;
}
