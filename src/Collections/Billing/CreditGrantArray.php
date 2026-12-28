<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\CreditGrant;
use \TypedArray\TypedCollection;

final class CreditGrantArray extends TypedCollection
{
    protected CreditGrant $type;
}
