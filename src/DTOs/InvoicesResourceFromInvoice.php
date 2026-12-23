<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class InvoicesResourceFromInvoice extends DTO
{
    #[Required, Length(max: 5000)]
    public string $action;

    #[Required]
    public string|Invoice $invoice;
}
