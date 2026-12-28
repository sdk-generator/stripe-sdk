<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Checkout;

use \StripeSDK\DTOs\Checkout\Session;
use \TypedArray\TypedCollection;

final class SessionArray extends TypedCollection
{
    protected Session $type;
}
