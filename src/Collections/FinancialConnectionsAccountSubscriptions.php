<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnectionsAccountSubscriptionsItem;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountSubscriptions extends TypedCollection
{
    protected FinancialConnectionsAccountSubscriptionsItem $type;
}
