<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Billing\Alert;
use \TypedArray\TypedCollection;

final class GetBillingAlertsResponse200Data extends TypedCollection
{
    protected Alert $type;
}
