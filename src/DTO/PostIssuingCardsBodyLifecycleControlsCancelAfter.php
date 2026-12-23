<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostIssuingCardsBodyLifecycleControlsCancelAfter extends DTO
{
    #[Required]
    public int $payment_count;
}
