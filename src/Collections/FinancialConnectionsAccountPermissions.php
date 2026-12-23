<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnections\AccountPermissions;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountPermissions extends TypedCollection
{
    protected AccountPermissions $type;
}
