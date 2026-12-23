<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PromotionCode;
use \TypedArray\TypedCollection;

final class GetPromotionCodesResponse200Data extends TypedCollection
{
    protected PromotionCode $type;
}
