<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItemAppliesTo;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItem extends DTO
{
    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItemAppliesTo $applies_to;

    public PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedulesItemBillUntil $bill_until;

    #[Length(max: 200)]
    public string $key;
}
