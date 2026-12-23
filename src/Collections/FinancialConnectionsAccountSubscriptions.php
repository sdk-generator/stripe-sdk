<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Subscriptions;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSubscriptions extends TypedCollection
{
    protected Subscriptions $type;
}
