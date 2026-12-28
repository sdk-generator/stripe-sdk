<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\AutomaticTax;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ConnectAccountReferenceType;

final class Liability extends DTO
{
    public string $account;

    #[Required]
    public ConnectAccountReferenceType $type;
}
