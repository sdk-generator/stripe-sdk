<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnections\AccountSubscriptions;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSubscriptions extends TypedCollection
{
    protected AccountSubscriptions $type;
}
