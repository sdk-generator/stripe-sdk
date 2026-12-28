<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\Hooks\Inputs\Tax;

final class Inputs extends DTO
{
    public Tax $tax;
}
