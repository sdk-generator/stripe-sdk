<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBodyRejectionReasons $rejection_reasons;
}
