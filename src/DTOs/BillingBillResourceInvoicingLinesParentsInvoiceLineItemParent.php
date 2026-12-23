<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingBillResourceInvoicingLinesParentsInvoiceLineItemParentType;

final class BillingBillResourceInvoicingLinesParentsInvoiceLineItemParent extends DTO
{
    public ?BillingBillResourceInvoicingLinesParentsInvoiceLineItemInvoiceItemParent $invoice_item_details;

    public ?BillingBillResourceInvoicingLinesParentsInvoiceLineItemSubscriptionItemParent $subscription_item_details;

    #[Required]
    public BillingBillResourceInvoicingLinesParentsInvoiceLineItemParentType $type;
}
