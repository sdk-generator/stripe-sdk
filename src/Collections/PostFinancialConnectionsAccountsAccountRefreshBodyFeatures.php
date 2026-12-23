<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Accounts\ByAccount\Refresh\PostFeatures;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsAccountsAccountRefreshBodyFeatures extends TypedMap
{
    protected PostFeatures $type;
}
