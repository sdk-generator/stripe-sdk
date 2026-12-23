<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPeriod extends DTO
{
    #[Required]
    public PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPeriodEnd $end;

    #[Required]
    public PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPeriodStart $start;
}
