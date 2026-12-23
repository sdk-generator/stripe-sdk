<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type61;

final class PostSubscriptionsBodyBillingMode extends DTO
{
    public PostSubscriptionsBodyBillingModeFlexible $flexible;

    #[Required]
    public Type61 $type;
}
