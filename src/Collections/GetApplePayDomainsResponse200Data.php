<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ApplePayDomain;
use \TypedArray\TypedCollection;

final class GetApplePayDomainsResponse200Data extends TypedCollection
{
    protected ApplePayDomain $type;
}
