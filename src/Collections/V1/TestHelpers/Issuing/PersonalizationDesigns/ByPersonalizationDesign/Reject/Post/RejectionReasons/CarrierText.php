<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post\RejectionReasons;

use \StripeSDK\Enums\IssuingPersonalizationDesignRejectionReasonsCarrierText;
use \TypedArray\TypedMap;

final class CarrierText extends TypedMap
{
    protected IssuingPersonalizationDesignRejectionReasonsCarrierText $type;
}
