<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Card;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerCardsResponse200Data extends TypedCollection
{
    protected Card $type;
}
