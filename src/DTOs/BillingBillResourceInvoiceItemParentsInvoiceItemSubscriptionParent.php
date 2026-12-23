<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoiceItemParentsInvoiceItemSubscriptionParent extends DTO
{
    #[Required, Length(max: 5000)]
    public string $subscription;

    #[Length(max: 5000)]
    public string $subscription_item;
}
