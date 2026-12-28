<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollection;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollection\Option1\{Business, Individual};

final class Option1 extends DTO
{
    public Business $business;

    public Individual $individual;
}
