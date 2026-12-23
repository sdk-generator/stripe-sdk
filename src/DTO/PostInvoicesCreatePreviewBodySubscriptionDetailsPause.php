<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InvoicingBehavior, Type100};

final class PostInvoicesCreatePreviewBodySubscriptionDetailsPause extends DTO
{
    public PostInvoicesCreatePreviewBodySubscriptionDetailsPauseBillFor $bill_for;

    public InvoicingBehavior $invoicing_behavior;

    public Type100 $type;
}
