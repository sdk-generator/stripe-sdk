<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyInvoiceCreation extends DTO
{
    #[Required]
    public bool $enabled;

    public PostCheckoutSessionsBodyInvoiceCreationInvoiceData $invoice_data;
}
