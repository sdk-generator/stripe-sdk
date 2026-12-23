<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Payto extends DTO
{
    #[Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public string $bsb_number;

    #[Length(max: 5000)]
    public string $pay_id;
}
