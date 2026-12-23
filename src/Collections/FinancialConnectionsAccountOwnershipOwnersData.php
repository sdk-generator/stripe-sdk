<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\FinancialConnections\AccountOwner;
use \TypedArray\TypedCollection;

final class FinancialConnectionsAccountOwnershipOwnersData extends TypedCollection
{
    protected AccountOwner $type;
}
