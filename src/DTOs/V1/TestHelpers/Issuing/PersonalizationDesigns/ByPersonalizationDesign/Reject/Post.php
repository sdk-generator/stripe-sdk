<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Reject\Post\RejectionReasons;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public RejectionReasons $rejection_reasons;
}
