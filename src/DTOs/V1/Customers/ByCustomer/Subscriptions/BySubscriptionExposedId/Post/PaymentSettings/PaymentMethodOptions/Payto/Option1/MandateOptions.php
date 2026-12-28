<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\Payto\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoiceMandateOptionsPaytoPurpose;

final class MandateOptions extends DTO
{
    public int $amount;

    public InvoiceMandateOptionsPaytoPurpose $purpose;
}
