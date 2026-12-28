<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\FinancialAccount;
use \TypedArray\TypedCollection;

final class FinancialAccountArray extends TypedCollection
{
    protected FinancialAccount $type;
}
