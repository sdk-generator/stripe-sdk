<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostIssuingCardsBodyLifecycleControls extends DTO
{
    #[Required]
    public PostIssuingCardsBodyLifecycleControlsCancelAfter $cancel_after;
}
