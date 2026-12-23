<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type114;

final class BillingCycleAnchor extends DTO
{
    public int $timestamp;

    #[Required]
    public Type114 $type;
}
