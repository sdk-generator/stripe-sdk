<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CardLogo;

final class IssuingPhysicalBundleFeatures extends DTO
{
    #[Required]
    public CardLogo $card_logo;

    #[Required]
    public CardLogo $carrier_text;

    #[Required]
    public CardLogo $second_line;
}
