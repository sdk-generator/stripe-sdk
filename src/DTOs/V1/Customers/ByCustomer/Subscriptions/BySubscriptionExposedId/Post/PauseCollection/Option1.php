<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PauseCollection;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionsResourcePauseCollectionBehavior;

final class Option1 extends DTO
{
    #[Required]
    public SubscriptionsResourcePauseCollectionBehavior $behavior;

    public int $resumes_at;
}
