<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostSubscriptionsBodyAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostSubscriptionsBodyAddInvoiceItemsItemPeriodStart $start;
}
