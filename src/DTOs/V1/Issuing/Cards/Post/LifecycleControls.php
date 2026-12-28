<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cards\Post\LifecycleControls\CancelAfter;

final class LifecycleControls extends DTO
{
    #[Required]
    public CancelAfter $cancel_after;
}
