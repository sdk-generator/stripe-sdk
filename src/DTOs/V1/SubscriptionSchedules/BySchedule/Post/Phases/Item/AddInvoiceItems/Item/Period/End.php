<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item\Period;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodEndType;

final class End extends DTO
{
    public int $timestamp;

    #[Required]
    public SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodEndType $type;
}
