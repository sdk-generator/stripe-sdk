<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodEpsBank;

final class PaymentMethodEps extends DTO
{
    public ?PaymentMethodEpsBank $bank;
}
