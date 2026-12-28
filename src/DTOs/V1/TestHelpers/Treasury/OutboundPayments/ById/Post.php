<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\Post\TrackingDetails;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public TrackingDetails $tracking_details;
}
