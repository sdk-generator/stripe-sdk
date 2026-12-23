<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type63;

final class SubscriptionsResourceBillingMode extends DTO
{
    public ?SubscriptionsResourceBillingModeFlexible $flexible;

    #[Required]
    public Type63 $type;

    public int $updated_at;
}
