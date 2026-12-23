<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Sessions\PostPrefetch;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsSessionsBodyPrefetch extends TypedMap
{
    protected PostPrefetch $type;
}
