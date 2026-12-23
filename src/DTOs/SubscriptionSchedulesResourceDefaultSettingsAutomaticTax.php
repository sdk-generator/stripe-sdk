<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisabledReason5;

final class SubscriptionSchedulesResourceDefaultSettingsAutomaticTax extends DTO
{
    public ?DisabledReason5 $disabled_reason;

    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;
}
