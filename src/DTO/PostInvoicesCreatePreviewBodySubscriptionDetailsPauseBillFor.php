<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillFor extends DTO
{
    public PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillForOutstandingUsageThrough $outstanding_usage_through;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillForUnusedTimeFrom $unused_time_from;
}
