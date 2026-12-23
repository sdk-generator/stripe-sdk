<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesInvoiceUpdateLinesBodyLines, StringMap};

final class Post extends DTO
{
    public StringMap $expand;

    public string|stdClass $invoice_metadata;

    #[Required]
    public PostInvoicesInvoiceUpdateLinesBodyLines $lines;
}
