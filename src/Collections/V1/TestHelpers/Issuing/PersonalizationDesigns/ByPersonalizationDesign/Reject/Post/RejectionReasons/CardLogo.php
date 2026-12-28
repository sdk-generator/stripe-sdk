<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post\RejectionReasons;

use \StripeSDK\Enums\IssuingPersonalizationDesignRejectionReasonsCardLogo;
use \TypedArray\TypedMap;

final class CardLogo extends TypedMap
{
    protected IssuingPersonalizationDesignRejectionReasonsCardLogo $type;
}
