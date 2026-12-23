<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AutomaticTax\Liability;

final class AutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public Liability $liability;
}
