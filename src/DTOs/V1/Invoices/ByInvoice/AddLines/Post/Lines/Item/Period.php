<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Period extends DTO
{
    #[Required]
    public int $end;

    #[Required]
    public int $start;
}
