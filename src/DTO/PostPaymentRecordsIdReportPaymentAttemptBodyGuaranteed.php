<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentRecordsIdReportPaymentAttemptBodyGuaranteed extends DTO
{
    #[Required]
    public int $guaranteed_at;
}
