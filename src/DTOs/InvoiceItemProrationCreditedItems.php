<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type34;

final class InvoiceItemProrationCreditedItems extends DTO
{
    #[Length(max: 5000)]
    public string $invoice_item;

    public CreditedItemsInvoiceLineItems $invoice_line_item_details;

    #[Required]
    public Type34 $type;
}
