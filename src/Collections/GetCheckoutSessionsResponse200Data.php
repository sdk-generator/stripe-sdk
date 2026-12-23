<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Checkout\Session;
use \TypedArray\TypedCollection;

final class GetCheckoutSessionsResponse200Data extends TypedCollection
{
    protected Session $type;
}
