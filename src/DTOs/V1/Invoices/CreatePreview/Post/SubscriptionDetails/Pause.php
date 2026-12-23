<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillFor;
use \StripeSDK\Enums\{InvoicingBehavior, Type105};

final class Pause extends DTO
{
    public BillFor $bill_for;

    public InvoicingBehavior $invoicing_behavior;

    public Type105 $type;
}
