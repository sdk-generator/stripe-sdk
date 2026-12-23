<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\IssuingCardholderPreferredLocalesItem;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodyPreferredLocales extends TypedMap
{
    protected IssuingCardholderPreferredLocalesItem $type;
}
