<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourceBillingModeType;

final class SubscriptionsResourceBillingMode extends DTO
{
    public ?SubscriptionsResourceBillingModeFlexible $flexible;

    #[Required]
    public SubscriptionsResourceBillingModeType $type;

    public int $updated_at;
}
