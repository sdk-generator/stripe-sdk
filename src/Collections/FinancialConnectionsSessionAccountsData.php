<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\FinancialConnectionsAccount;
use \TypedArray\TypedCollection;

final class FinancialConnectionsSessionAccountsData extends TypedCollection
{
    protected FinancialConnectionsAccount $type;
}
