<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\RefundPayment\Post;

use \SDKRuntime\Models\DTO;

final class RefundPaymentConfig extends DTO
{
    public bool $enable_customer_cancellation;
}
