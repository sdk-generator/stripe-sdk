<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason\Options;

final class CancellationReason extends DTO
{
    #[Required]
    public bool $enabled;

    public StringMap|string $feedback_options;

    public Options|string $options;
}
