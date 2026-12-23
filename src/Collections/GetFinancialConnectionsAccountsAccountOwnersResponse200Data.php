<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\FinancialConnectionsAccountOwner;
use \TypedArray\TypedCollection;

final class GetFinancialConnectionsAccountsAccountOwnersResponse200Data extends TypedCollection
{
    protected FinancialConnectionsAccountOwner $type;
}
