<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceThresholdReasonItemReasons;

final class InvoiceThresholdReason extends DTO
{
    public ?int $amount_gte;

    #[Required]
    public InvoiceThresholdReasonItemReasons $item_reasons;
}
