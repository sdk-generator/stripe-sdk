<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyRestrictionsOption1CompletedSessions extends DTO
{
    #[Required]
    public int $limit;
}
