<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingBillResourceInvoicingParentsInvoiceParentType;

final class BillingBillResourceInvoicingParentsInvoiceParent extends DTO
{
    public ?BillingBillResourceInvoicingParentsInvoiceQuoteParent $quote_details;

    public ?BillingBillResourceInvoicingParentsInvoiceSubscriptionParent $subscription_details;

    #[Required]
    public BillingBillResourceInvoicingParentsInvoiceParentType $type;
}
