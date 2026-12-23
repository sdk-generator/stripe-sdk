<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ThreeDSecure\Authentication;
use \TypedArray\TypedCollection;

final class GetThreeDSecureAuthenticationsResponse200Data extends TypedCollection
{
    protected Authentication $type;
}
