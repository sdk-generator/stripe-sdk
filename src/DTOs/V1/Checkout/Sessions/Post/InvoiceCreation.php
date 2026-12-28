<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData;

final class InvoiceCreation extends DTO
{
    #[Required]
    public bool $enabled;

    public InvoiceData $invoice_data;
}
