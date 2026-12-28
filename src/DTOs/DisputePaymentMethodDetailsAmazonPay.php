<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputePaymentMethodDetailsAmazonPayDisputeType;

final class DisputePaymentMethodDetailsAmazonPay extends DTO
{
    public ?DisputePaymentMethodDetailsAmazonPayDisputeType $dispute_type;
}
