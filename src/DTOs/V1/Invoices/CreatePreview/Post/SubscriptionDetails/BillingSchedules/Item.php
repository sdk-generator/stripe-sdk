<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\AppliesTo;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\BillUntil;

final class Item extends DTO
{
    public AppliesTo $applies_to;

    public BillUntil $bill_until;

    #[Length(max: 200)]
    public string $key;
}
