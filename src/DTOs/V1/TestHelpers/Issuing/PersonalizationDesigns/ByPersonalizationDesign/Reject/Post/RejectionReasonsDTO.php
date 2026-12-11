<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post;

/**
 * rejection_reasons_param
 *
 * The reason(s) the personalization design was rejected.
 */
final class RejectionReasonsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\CardLogo\RejectionReasonsEnumArray $card_logo;
    public \StripeSDK\Collections\CarrierTextEnumArray $carrier_text;
}
