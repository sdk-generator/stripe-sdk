<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Accounts\ByAccount\Subscribe\PostFeatures;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsAccountsAccountSubscribeBodyFeatures extends TypedMap
{
    protected PostFeatures $type;
}
