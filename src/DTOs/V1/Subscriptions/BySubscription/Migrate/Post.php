<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post\BillingMode;

final class Post extends DTO
{
    #[Required]
    public BillingMode $billing_mode;

    public StringMap $expand;
}
