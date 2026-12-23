<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\CreditBalanceTransaction;
use \TypedArray\TypedCollection;

final class GetBillingCreditBalanceTransactionsResponse200Data extends TypedCollection
{
    protected CreditBalanceTransaction $type;
}
