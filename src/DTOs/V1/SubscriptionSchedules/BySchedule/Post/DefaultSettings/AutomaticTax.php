<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\AutomaticTax\Liability;

final class AutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public Liability $liability;
}
