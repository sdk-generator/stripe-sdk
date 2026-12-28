<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\CancellationDetailsFeedback;

final class CancellationDetails extends DTO
{
    public string $comment;

    public CancellationDetailsFeedback $feedback;

    #[Length(max: 5000)]
    public string $feedback_option;
}
