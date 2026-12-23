<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CardLogo2, CarrierText2, SecondLine};

final class IssuingPhysicalBundleFeatures extends DTO
{
    #[Required]
    public CardLogo2 $card_logo;

    #[Required]
    public CarrierText2 $carrier_text;

    #[Required]
    public SecondLine $second_line;
}
