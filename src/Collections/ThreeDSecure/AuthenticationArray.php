<?php
declare(strict_types=1);

namespace StripeSDK\Collections\ThreeDSecure;

use \StripeSDK\DTOs\ThreeDSecure\Authentication;
use \TypedArray\TypedCollection;

final class AuthenticationArray extends TypedCollection
{
    protected Authentication $type;
}
