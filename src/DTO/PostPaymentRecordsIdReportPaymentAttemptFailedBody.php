<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentRecordsIdReportPaymentAttemptFailedBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $failed_at;

    public string|stdClass $metadata;
}
