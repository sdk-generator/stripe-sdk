<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodStart $start;
}
