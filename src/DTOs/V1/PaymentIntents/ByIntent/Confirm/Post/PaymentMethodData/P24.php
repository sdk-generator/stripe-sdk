<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank4;

final class P24 extends DTO
{
    public Bank4 $bank;
}
