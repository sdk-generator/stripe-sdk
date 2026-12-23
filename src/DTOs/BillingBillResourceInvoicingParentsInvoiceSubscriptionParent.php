<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class BillingBillResourceInvoicingParentsInvoiceSubscriptionParent extends DTO
{
    public ?StringMap $metadata;

    #[Required]
    public string|Subscription $subscription;

    public int $subscription_proration_date;
}
