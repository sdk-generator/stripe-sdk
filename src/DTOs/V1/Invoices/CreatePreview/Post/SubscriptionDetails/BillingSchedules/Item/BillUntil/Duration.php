<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\BillUntil;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\BillUntil\DurationInterval;

final class Duration extends DTO
{
    #[Required]
    public DurationInterval $interval;

    public int $interval_count;
}
