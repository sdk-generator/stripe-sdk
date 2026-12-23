<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\PaymentMethodDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Custom extends DTO
{
    #[Length(max: 5000)]
    public string $display_name;

    #[Length(max: 5000)]
    public string $type;
}
