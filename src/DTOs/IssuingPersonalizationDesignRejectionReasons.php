<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    IssuingPersonalizationDesignRejectionReasonsCardLogo, IssuingPersonalizationDesignRejectionReasonsCarrierText
};

final class IssuingPersonalizationDesignRejectionReasons extends DTO
{
    public ?IssuingPersonalizationDesignRejectionReasonsCardLogo $card_logo;

    public ?IssuingPersonalizationDesignRejectionReasonsCarrierText $carrier_text;
}
