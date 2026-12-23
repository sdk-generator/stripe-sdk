<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SupportedPaymentMethodTypes;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSupportedPaymentMethodTypes extends TypedCollection
{
    protected SupportedPaymentMethodTypes $type;
}
