<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsIdReportPaymentAttemptBodyFailed extends DTO
{
    #[Required]
    public int $failed_at;
}
