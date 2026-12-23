<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\AfterCompletion;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Redirect extends DTO
{
    #[Required]
    public string $return_url;
}
