<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubscriptionScheduleAddInvoiceItemPeriod extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodEnd $end;

    #[Required]
    public SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodStart $start;
}
