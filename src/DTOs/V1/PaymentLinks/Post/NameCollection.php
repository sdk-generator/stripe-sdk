<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\NameCollection\{Business, Individual};

final class NameCollection extends DTO
{
    public Business $business;

    public Individual $individual;
}
