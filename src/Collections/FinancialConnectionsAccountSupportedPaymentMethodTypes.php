<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnectionsAccountSupportedPaymentMethodTypesItem;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSupportedPaymentMethodTypes extends TypedCollection
{
    protected FinancialConnectionsAccountSupportedPaymentMethodTypesItem $type;
}
