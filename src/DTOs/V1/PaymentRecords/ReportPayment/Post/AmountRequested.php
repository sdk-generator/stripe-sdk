<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ReportPayment\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AmountRequested extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public int $value;
}
