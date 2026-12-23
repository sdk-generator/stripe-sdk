<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CancellationReason6;

final class PostPaymentIntentsIntentCancelBody extends DTO
{
    #[Length(max: 5000)]
    public CancellationReason6 $cancellation_reason;

    public StringMap $expand;
}
