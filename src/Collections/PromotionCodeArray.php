<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PromotionCode;
use \TypedArray\TypedCollection;

final class PromotionCodeArray extends TypedCollection
{
    protected PromotionCode $type;
}
