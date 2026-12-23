<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportRefund\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Amount extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public int $value;
}
