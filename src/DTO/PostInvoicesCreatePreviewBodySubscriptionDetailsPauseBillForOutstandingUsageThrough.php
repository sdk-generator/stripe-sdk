<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type109;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillForOutstandingUsageThrough extends DTO
{
    #[Required]
    public Type109 $type;
}
