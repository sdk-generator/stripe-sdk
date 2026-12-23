<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\Hooks\Inputs;

final class Hooks extends DTO
{
    public Inputs $inputs;
}
