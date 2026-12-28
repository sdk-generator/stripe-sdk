<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\CreditBalanceTransaction;
use \TypedArray\TypedCollection;

final class CreditBalanceTransactionArray extends TypedCollection
{
    protected CreditBalanceTransaction $type;
}
