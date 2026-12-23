<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Accounts\ByAccount\Unsubscribe\PostFeatures;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsAccountsAccountUnsubscribeBodyFeatures extends TypedMap
{
    protected PostFeatures $type;
}
