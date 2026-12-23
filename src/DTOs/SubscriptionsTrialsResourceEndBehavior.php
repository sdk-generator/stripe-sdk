<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsTrialsResourceEndBehaviorMissingPaymentMethod;

final class SubscriptionsTrialsResourceEndBehavior extends DTO
{
    #[Required]
    public SubscriptionsTrialsResourceEndBehaviorMissingPaymentMethod $missing_payment_method;
}
