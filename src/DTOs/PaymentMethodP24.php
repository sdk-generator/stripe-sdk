<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodP24Bank;

final class PaymentMethodP24 extends DTO
{
    public ?PaymentMethodP24Bank $bank;
}
