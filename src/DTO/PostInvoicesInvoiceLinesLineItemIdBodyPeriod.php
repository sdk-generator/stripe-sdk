<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceLinesLineItemIdBodyPeriod extends DTO
{
    #[Required]
    public int $end;

    #[Required]
    public int $start;
}
