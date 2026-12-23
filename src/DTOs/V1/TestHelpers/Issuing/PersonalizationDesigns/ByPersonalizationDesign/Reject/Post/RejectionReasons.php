<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBodyRejectionReasonsCardLogo,
    PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBodyRejectionReasonsCarrierText
};

final class RejectionReasons extends DTO
{
    public PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBodyRejectionReasonsCardLogo $card_logo;

    public PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBodyRejectionReasonsCarrierText $carrier_text;
}
