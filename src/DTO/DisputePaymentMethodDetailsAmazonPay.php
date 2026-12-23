<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputeType;

final class DisputePaymentMethodDetailsAmazonPay extends DTO
{
    public ?DisputeType $dispute_type;
}
