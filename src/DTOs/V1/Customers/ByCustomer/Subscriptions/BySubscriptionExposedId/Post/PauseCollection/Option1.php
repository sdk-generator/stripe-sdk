<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PauseCollection;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PauseCollection\Option1Behavior;

final class Option1 extends DTO
{
    #[Required]
    public Option1Behavior $behavior;

    public int $resumes_at;
}
