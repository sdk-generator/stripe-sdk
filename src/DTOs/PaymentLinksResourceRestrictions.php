<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceRestrictions extends DTO
{
    #[Required]
    public PaymentLinksResourceCompletedSessions $completed_sessions;
}
