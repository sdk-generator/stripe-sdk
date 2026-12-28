<?php
declare(strict_types=1);

namespace StripeSDK\Collections\FinancialConnections\Account;

use \StripeSDK\Enums\AccountSupportedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class SupportedPaymentMethodTypes extends TypedCollection
{
    protected AccountSupportedPaymentMethodTypes $type;
}
