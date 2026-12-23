<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\ByItem\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CurrentTrial extends DTO
{
    #[Required, Length(max: 5000)]
    public string $trial_offer;
}
