<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type112;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodEnd extends DTO
{
    public int $timestamp;

    #[Required]
    public Type112 $type;
}
