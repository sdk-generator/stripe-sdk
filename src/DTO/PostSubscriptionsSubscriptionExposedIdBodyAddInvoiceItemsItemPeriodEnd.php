<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type118;

final class PostSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemPeriodEnd extends DTO
{
    public int $timestamp;

    #[Required]
    public Type118 $type;
}
