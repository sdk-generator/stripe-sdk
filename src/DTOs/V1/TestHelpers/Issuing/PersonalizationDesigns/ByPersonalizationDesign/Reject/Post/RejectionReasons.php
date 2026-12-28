<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post\RejectionReasons\{
    CardLogo, CarrierText
};

final class RejectionReasons extends DTO
{
    public CardLogo $card_logo;

    public CarrierText $carrier_text;
}
