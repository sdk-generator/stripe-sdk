<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingCreditGrant;
use \TypedArray\TypedCollection;

final class GetBillingCreditGrantsResponse200Data extends TypedCollection
{
    protected BillingCreditGrant $type;
}
