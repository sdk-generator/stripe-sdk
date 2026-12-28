<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod;

final class SubscriptionsTrialsResourceEndBehavior extends DTO
{
    #[Required]
    public SubscriptionsResourceTrialSettingsEndBehaviorMissingPaymentMethod $missing_payment_method;
}
