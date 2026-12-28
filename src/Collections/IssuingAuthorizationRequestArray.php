<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\IssuingAuthorizationRequest;
use \TypedArray\TypedCollection;

final class IssuingAuthorizationRequestArray extends TypedCollection
{
    protected IssuingAuthorizationRequest $type;
}
