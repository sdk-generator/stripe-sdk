<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\SubscriptionData\BillingMode\Flexible;
use \StripeSDK\Enums\QuotesResourceSubscriptionDataBillingModeType;

final class BillingMode extends DTO
{
    public Flexible $flexible;

    #[Required]
    public QuotesResourceSubscriptionDataBillingModeType $type;
}
