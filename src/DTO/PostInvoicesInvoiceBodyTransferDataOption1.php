<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyTransferDataOption1 extends DTO
{
    public int $amount;

    #[Required]
    public string $destination;
}
