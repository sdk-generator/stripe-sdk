<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoiceItemThresholdReasonArray;

final class InvoiceThresholdReason extends DTO
{
    public ?int $amount_gte;

    #[Required]
    public InvoiceItemThresholdReasonArray $item_reasons;
}
