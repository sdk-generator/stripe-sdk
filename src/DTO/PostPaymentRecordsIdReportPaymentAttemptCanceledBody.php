<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentRecordsIdReportPaymentAttemptCanceledBody extends DTO
{
    #[Required]
    public int $canceled_at;

    public StringMap $expand;

    public string|stdClass $metadata;
}
