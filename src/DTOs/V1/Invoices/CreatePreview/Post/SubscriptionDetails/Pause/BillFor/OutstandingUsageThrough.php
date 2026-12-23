<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillFor;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type115;

final class OutstandingUsageThrough extends DTO
{
    #[Required]
    public Type115 $type;
}
