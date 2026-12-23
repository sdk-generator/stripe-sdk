<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CheckoutFinancialConnectionsPaymentMethodOptionsPermissionsItem;
use \TypedArray\TypedCollection;

final class PostInvoicesBodyPaymentSettingsPaymentMethodOptionsUsBankAccountOption1FinancialConnectionsPermissions extends TypedCollection
{
    protected CheckoutFinancialConnectionsPaymentMethodOptionsPermissionsItem $type;
}
