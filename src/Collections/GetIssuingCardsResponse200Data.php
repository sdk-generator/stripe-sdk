<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingCard;
use \TypedArray\TypedCollection;

final class GetIssuingCardsResponse200Data extends TypedCollection
{
    protected IssuingCard $type;
}
