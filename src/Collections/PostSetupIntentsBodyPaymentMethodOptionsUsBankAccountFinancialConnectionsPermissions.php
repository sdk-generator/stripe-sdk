<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissionsItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsPermissions extends TypedMap
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissionsItem $type;
}
