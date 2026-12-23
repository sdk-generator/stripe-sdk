<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank;

final class PaymentMethodEps extends DTO
{
    public ?Bank $bank;
}
