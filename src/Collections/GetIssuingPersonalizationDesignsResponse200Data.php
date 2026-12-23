<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\PersonalizationDesign;
use \TypedArray\TypedCollection;

final class GetIssuingPersonalizationDesignsResponse200Data extends TypedCollection
{
    protected PersonalizationDesign $type;
}
