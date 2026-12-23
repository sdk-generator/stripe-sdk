<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourcePausedStatusDetailsSubscriptionType;

final class SubscriptionsResourcePausedStatusDetailsSubscription extends DTO
{
    #[Required]
    public SubscriptionsResourcePausedStatusDetailsSubscriptionType $type;
}
