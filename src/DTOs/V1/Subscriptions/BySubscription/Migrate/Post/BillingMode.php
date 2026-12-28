<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Migrate\Post\BillingMode\Flexible;

final class BillingMode extends DTO
{
    public Flexible $flexible;

    #[Wire('type')]
    public const string TYPE = 'flexible';
}
