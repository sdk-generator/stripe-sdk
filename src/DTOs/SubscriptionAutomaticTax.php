<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionAutomaticTaxDisabledReason;

final class SubscriptionAutomaticTax extends DTO
{
    public ?SubscriptionAutomaticTaxDisabledReason $disabled_reason;

    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;
}
