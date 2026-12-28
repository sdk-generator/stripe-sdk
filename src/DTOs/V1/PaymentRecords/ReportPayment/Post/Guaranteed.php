<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ReportPayment\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Guaranteed extends DTO
{
    #[Required]
    public int $guaranteed_at;
}
