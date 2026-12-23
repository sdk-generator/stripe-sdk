<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Sessions\PostPermissions;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsSessionsBodyPermissions extends TypedMap
{
    protected PostPermissions $type;
}
