<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceCompletedSessions extends DTO
{
    #[Required]
    public int $count;

    #[Required]
    public int $limit;
}
