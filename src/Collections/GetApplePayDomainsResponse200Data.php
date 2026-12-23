<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ApplePayDomain;
use \TypedArray\TypedCollection;

final class GetApplePayDomainsResponse200Data extends TypedCollection
{
    protected ApplePayDomain $type;
}
