<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnectionsAccountSubscriptionsItem;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsAccountsAccountSubscribeBodyFeatures extends TypedMap
{
    protected FinancialConnectionsAccountSubscriptionsItem $type;
}
