<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Customer;
use \TypedArray\TypedCollection;

final class GetCustomersResponse200Data extends TypedCollection
{
    protected Customer $type;
}
