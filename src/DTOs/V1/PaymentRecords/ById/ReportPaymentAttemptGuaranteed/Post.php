<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptGuaranteed;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $guaranteed_at;

    public string|stdClass $metadata;
}
