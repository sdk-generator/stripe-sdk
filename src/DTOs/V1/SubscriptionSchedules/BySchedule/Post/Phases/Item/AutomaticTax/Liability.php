<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AutomaticTax;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AutomaticTax\LiabilityType;

final class Liability extends DTO
{
    public string $account;

    #[Required]
    public LiabilityType $type;
}
