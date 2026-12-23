<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingCreditBalanceTransaction;
use \TypedArray\TypedCollection;

final class GetBillingCreditBalanceTransactionsResponse200Data extends TypedCollection
{
    protected BillingCreditBalanceTransaction $type;
}
