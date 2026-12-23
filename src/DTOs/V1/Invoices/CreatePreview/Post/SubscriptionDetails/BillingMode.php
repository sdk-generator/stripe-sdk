<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\Flexible;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingModeType;

final class BillingMode extends DTO
{
    public Flexible $flexible;

    #[Required]
    public BillingModeType $type;
}
