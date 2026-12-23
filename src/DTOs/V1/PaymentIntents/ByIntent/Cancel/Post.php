<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Cancel;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Cancel\PostCancellationReason;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public PostCancellationReason $cancellation_reason;

    public StringMap $expand;
}
