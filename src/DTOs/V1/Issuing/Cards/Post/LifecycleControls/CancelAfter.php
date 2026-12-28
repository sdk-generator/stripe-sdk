<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post\LifecycleControls;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CancelAfter extends DTO
{
    #[Required]
    public int $payment_count;
}
