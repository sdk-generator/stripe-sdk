<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceInvoiceCreation extends DTO
{
    #[Required]
    public bool $enabled;

    public ?PaymentLinksResourceInvoiceSettings $invoice_data;
}
