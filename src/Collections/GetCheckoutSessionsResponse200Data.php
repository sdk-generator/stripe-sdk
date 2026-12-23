<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CheckoutSession;
use \TypedArray\TypedCollection;

final class GetCheckoutSessionsResponse200Data extends TypedCollection
{
    protected CheckoutSession $type;
}
