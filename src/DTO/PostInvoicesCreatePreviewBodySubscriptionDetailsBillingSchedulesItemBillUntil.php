<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type75;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItemBillUntil extends DTO
{
    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItemBillUntilDuration $duration;

    public int $timestamp;

    #[Required]
    public Type75 $type;
}
