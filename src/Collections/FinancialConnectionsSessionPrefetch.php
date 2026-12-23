<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\FinancialConnections\SessionPrefetch;
use \TypedArray\TypedCollection;

final class FinancialConnectionsSessionPrefetch extends TypedCollection
{
    protected SessionPrefetch $type;
}
