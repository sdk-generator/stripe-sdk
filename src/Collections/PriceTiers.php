<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PriceTier;
use \TypedArray\TypedCollection;

final class PriceTiers extends TypedCollection
{
    protected PriceTier $type;
}
