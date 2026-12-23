<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CancellationReason4;

final class PostSetupIntentsIntentCancelBody extends DTO
{
    #[Length(max: 5000)]
    public CancellationReason4 $cancellation_reason;

    public StringMap $expand;
}
