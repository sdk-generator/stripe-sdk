<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingCreditGrantsResourceApplicablePrice;
use \TypedArray\TypedCollection;

final class BillingCreditGrantsResourceScopePrices extends TypedCollection
{
    protected BillingCreditGrantsResourceApplicablePrice $type;
}
