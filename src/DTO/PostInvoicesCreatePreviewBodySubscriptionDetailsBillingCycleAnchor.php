<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type114;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsBillingCycleAnchor extends DTO
{
    public int $timestamp;

    #[Required]
    public Type114 $type;
}
