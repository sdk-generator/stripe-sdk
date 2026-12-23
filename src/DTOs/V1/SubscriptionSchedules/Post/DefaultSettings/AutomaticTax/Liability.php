<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\DefaultSettings\AutomaticTax;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\SubscriptionSchedules\Post\DefaultSettings\AutomaticTax\LiabilityType;

final class Liability extends DTO
{
    public string $account;

    #[Required]
    public LiabilityType $type;
}
