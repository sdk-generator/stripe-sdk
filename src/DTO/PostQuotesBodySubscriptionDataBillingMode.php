<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type63;

final class PostQuotesBodySubscriptionDataBillingMode extends DTO
{
    public PostQuotesBodySubscriptionDataBillingModeFlexible $flexible;

    #[Required]
    public Type63 $type;
}
