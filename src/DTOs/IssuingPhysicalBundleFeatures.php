<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    IssuingPhysicalBundleFeaturesCardLogo, IssuingPhysicalBundleFeaturesCarrierText,
    IssuingPhysicalBundleFeaturesSecondLine
};

final class IssuingPhysicalBundleFeatures extends DTO
{
    #[Required]
    public IssuingPhysicalBundleFeaturesCardLogo $card_logo;

    #[Required]
    public IssuingPhysicalBundleFeaturesCarrierText $carrier_text;

    #[Required]
    public IssuingPhysicalBundleFeaturesSecondLine $second_line;
}
