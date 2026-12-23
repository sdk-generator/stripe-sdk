<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostSubscriptionsSubscriptionMigrateBody extends DTO
{
    #[Required]
    public PostSubscriptionsSubscriptionMigrateBodyBillingMode $billing_mode;

    public StringMap $expand;
}
