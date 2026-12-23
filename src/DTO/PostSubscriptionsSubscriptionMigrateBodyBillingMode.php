<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionMigrateBodyBillingMode extends DTO
{
    public PostSubscriptionsSubscriptionMigrateBodyBillingModeFlexible $flexible;

    #[Wire('type')]
    public const string TYPE = 'flexible';
}
