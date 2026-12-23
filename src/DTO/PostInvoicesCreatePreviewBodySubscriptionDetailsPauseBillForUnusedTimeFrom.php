<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type116;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillForUnusedTimeFrom extends DTO
{
    #[Required]
    public Type116 $type;
}
