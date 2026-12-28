<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingPersonalizationDesignRejectionReasons\{CardLogo, CarrierText};

final class IssuingPersonalizationDesignRejectionReasons extends DTO
{
    public ?CardLogo $card_logo;

    public ?CarrierText $carrier_text;
}
