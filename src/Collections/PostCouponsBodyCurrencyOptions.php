<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostCouponsBodyCurrencyOptionsItem;
use \TypedArray\TypedMap;

final class PostCouponsBodyCurrencyOptions extends TypedMap
{
    protected PostCouponsBodyCurrencyOptionsItem $type;
}
