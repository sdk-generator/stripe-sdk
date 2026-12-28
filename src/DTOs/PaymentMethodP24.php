<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsP24Bank;

final class PaymentMethodP24 extends DTO
{
    public ?PaymentMethodDetailsP24Bank $bank;
}
