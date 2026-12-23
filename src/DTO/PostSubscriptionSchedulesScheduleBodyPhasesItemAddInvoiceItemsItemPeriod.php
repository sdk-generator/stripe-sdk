<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostSubscriptionSchedulesScheduleBodyPhasesItemAddInvoiceItemsItemPeriodStart $start;
}
