<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type61;

final class PostCheckoutSessionsBodySubscriptionDataBillingMode extends DTO
{
    public PostCheckoutSessionsBodySubscriptionDataBillingModeFlexible $flexible;

    #[Required]
    public Type61 $type;
}
