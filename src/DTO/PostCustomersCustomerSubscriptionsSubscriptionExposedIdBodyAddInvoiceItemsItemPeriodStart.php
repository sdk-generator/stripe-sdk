<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type119;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodStart extends DTO
{
    public int $timestamp;

    #[Required]
    public Type119 $type;
}
