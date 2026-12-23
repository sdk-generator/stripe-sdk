<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\BillingAlert;
use \TypedArray\TypedCollection;

final class GetBillingAlertsResponse200Data extends TypedCollection
{
    protected BillingAlert $type;
}
