<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\Restrictions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CompletedSessions extends DTO
{
    #[Required]
    public int $limit;
}
