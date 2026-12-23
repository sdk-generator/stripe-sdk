<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoicingLinesParentsInvoiceLineItemInvoiceItemParent extends DTO
{
    #[Required, Length(max: 5000)]
    public string $invoice_item;

    #[Required]
    public bool $proration;

    public ?BillingBillResourceInvoicingLinesCommonProrationDetails $proration_details;

    #[Length(max: 5000), NullableField]
    public ?string $subscription;
}
