<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type76;

final class SubscriptionsResourcePausedStatusDetailsSubscription extends DTO
{
    #[Required]
    public Type76 $type;
}
