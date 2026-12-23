<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\CreditGrant;
use \TypedArray\TypedCollection;

final class GetBillingCreditGrantsResponse200Data extends TypedCollection
{
    protected CreditGrant $type;
}
