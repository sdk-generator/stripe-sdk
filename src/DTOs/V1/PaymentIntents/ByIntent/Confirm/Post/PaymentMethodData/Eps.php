<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsEpsBank;

final class Eps extends DTO
{
    #[Length(max: 5000)]
    public PaymentMethodDetailsEpsBank $bank;
}
