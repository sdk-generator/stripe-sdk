<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Subscriptions\Post\BillingMode\Flexible;
use \StripeSDK\Enums\V1\Subscriptions\Post\BillingModeType;

final class BillingMode extends DTO
{
    public Flexible $flexible;

    #[Required]
    public BillingModeType $type;
}
