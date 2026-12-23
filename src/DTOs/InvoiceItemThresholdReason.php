<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class InvoiceItemThresholdReason extends DTO
{
    #[Required]
    public Strings $line_item_ids;

    #[Required]
    public int $usage_gte;
}
