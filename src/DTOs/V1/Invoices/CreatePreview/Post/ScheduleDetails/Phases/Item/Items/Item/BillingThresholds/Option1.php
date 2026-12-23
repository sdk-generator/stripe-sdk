<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\Items\Item\BillingThresholds;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public int $usage_gte;
}
