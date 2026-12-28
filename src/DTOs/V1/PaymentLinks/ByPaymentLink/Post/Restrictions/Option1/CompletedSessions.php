<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CompletedSessions extends DTO
{
    #[Required]
    public int $limit;
}
