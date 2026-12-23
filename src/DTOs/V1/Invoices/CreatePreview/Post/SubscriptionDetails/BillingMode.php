<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingMode\Flexible;
use \StripeSDK\Enums\Type63;

final class BillingMode extends DTO
{
    public Flexible $flexible;

    #[Required]
    public Type63 $type;
}
