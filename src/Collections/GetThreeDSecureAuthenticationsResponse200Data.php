<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ThreeDSecureAuthentication;
use \TypedArray\TypedCollection;

final class GetThreeDSecureAuthenticationsResponse200Data extends TypedCollection
{
    protected ThreeDSecureAuthentication $type;
}
