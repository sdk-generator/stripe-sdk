<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Billing;

use \StripeSDK\DTOs\Billing\Alert;
use \TypedArray\TypedCollection;

final class AlertArray extends TypedCollection
{
    protected Alert $type;
}
