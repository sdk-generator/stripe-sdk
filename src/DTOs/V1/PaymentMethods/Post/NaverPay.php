<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Funding;

final class NaverPay extends DTO
{
    public Funding $funding;
}
