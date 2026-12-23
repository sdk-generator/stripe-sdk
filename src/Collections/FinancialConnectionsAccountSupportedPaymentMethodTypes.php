<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnections\AccountSupportedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSupportedPaymentMethodTypes extends TypedCollection
{
    protected AccountSupportedPaymentMethodTypes $type;
}
