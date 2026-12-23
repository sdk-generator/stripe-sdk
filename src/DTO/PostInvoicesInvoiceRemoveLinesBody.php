<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesInvoiceRemoveLinesBodyLines, StringMap};

final class PostInvoicesInvoiceRemoveLinesBody extends DTO
{
    public StringMap $expand;

    public string|stdClass $invoice_metadata;

    #[Required]
    public PostInvoicesInvoiceRemoveLinesBodyLines $lines;
}
