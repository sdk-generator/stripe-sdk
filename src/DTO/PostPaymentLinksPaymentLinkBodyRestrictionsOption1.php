<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyRestrictionsOption1 extends DTO
{
    #[Required]
    public PostPaymentLinksPaymentLinkBodyRestrictionsOption1CompletedSessions $completed_sessions;
}
