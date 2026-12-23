<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourceDefaultSettingsAutomaticTaxDisabledReason;

final class SubscriptionSchedulesResourceDefaultSettingsAutomaticTax extends DTO
{
    public ?SubscriptionSchedulesResourceDefaultSettingsAutomaticTaxDisabledReason $disabled_reason;

    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;
}
