<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemPeriodStart $start;
}
