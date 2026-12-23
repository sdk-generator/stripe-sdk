<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class DeleteCustomersCustomerSubscriptionsSubscriptionExposedIdBody extends DTO
{
    public StringMap $expand;

    public bool $invoice_now;

    public bool $prorate;
}
