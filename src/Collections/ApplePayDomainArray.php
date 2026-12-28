<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ApplePayDomain;
use \TypedArray\TypedCollection;

final class ApplePayDomainArray extends TypedCollection
{
    protected ApplePayDomain $type;
}
