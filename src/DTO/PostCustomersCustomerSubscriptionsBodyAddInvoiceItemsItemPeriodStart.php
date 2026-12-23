<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type113;

final class PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemPeriodStart extends DTO
{
    public int $timestamp;

    #[Required]
    public Type113 $type;
}
