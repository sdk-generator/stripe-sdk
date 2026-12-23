<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodStart $start;
}
