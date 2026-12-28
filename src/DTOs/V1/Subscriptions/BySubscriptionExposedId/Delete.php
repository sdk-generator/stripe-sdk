<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Delete\CancellationDetails;

final class Delete extends DTO
{
    public CancellationDetails $cancellation_details;

    public StringMap $expand;

    public bool $invoice_now;

    public bool $prorate;
}
