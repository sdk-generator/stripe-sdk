<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnectionsAccountSubscriptionsItem;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures extends TypedMap
{
    protected FinancialConnectionsAccountSubscriptionsItem $type;
}
