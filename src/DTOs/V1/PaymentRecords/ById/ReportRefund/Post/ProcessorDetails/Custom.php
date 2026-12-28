<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post\ProcessorDetails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Custom extends DTO
{
    #[Required, Length(max: 5000)]
    public string $refund_reference;
}
