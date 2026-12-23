<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodIdealBank, PaymentMethodIdealBic};

final class PaymentMethodIdeal extends DTO
{
    public ?PaymentMethodIdealBank $bank;

    public ?PaymentMethodIdealBic $bic;
}
