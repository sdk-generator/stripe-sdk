<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\BillUntil\Duration;
use \StripeSDK\Enums\SubscriptionsResourceBillingSchedulesBillUntilType;

final class BillUntil extends DTO
{
    public Duration $duration;

    public int $timestamp;

    #[Required]
    public SubscriptionsResourceBillingSchedulesBillUntilType $type;
}
