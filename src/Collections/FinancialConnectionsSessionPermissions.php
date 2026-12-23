<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnections\SessionPermissions;
use \TypedArray\TypedCollection;

final class FinancialConnectionsSessionPermissions extends TypedCollection
{
    protected SessionPermissions $type;
}
