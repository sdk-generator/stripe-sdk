<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Customer;
use \TypedArray\TypedCollection;

final class CustomerArray extends TypedCollection
{
    protected Customer $type;
}
