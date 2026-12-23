<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingPersonalizationDesign;
use \TypedArray\TypedCollection;

final class GetIssuingPersonalizationDesignsResponse200Data extends TypedCollection
{
    protected IssuingPersonalizationDesign $type;
}
