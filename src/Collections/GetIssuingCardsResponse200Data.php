<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Card;
use \TypedArray\TypedCollection;

final class GetIssuingCardsResponse200Data extends TypedCollection
{
    protected Card $type;
}
