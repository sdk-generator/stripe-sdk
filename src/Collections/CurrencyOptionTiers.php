<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PriceTier;
use \TypedArray\TypedCollection;

final class CurrencyOptionTiers extends TypedCollection
{
    protected PriceTier $type;
}
