<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type108;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsBillingCycleAnchor extends DTO
{
    public int $timestamp;

    #[Required]
    public Type108 $type;
}
