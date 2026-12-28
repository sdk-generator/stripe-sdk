<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\FinancialConnections\Accounts\ByAccount\Refresh\Post;

use \StripeSDK\Enums\V1\FinancialConnections\Accounts\ByAccount\Refresh\PostFeatures;
use \TypedArray\TypedMap;

final class Features extends TypedMap
{
    protected PostFeatures $type;
}
