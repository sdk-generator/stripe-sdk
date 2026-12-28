<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Card;
use \TypedArray\TypedCollection;

final class CardArray extends TypedCollection
{
    protected Card $type;
}
