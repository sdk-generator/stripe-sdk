<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Behavior;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyPauseCollectionOption1 extends DTO
{
    #[Required]
    public Behavior $behavior;

    public int $resumes_at;
}
