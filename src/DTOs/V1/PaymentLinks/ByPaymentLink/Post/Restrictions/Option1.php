<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions\Option1\CompletedSessions;

final class Option1 extends DTO
{
    #[Required]
    public CompletedSessions $completed_sessions;
}
