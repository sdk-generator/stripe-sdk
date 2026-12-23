<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsIdReportRefundBodyRefunded extends DTO
{
    #[Required]
    public int $refunded_at;
}
