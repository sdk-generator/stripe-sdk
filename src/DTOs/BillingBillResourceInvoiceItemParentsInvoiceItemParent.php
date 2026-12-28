<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class BillingBillResourceInvoiceItemParentsInvoiceItemParent extends DTO
{
    public ?BillingBillResourceInvoiceItemParentsInvoiceItemSubscriptionParent $subscription_details;

    #[Wire('type')]
    public const string TYPE = 'subscription_details';
}
