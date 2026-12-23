<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CreditBalance;
use \TypedArray\TypedCollection;

final class BillingCreditBalanceSummaryBalances extends TypedCollection
{
    protected CreditBalance $type;
}
