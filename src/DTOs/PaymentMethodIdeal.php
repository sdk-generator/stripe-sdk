<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodDetailsIdealBank, PaymentMethodDetailsIdealBic};

final class PaymentMethodIdeal extends DTO
{
    public ?PaymentMethodDetailsIdealBank $bank;

    public ?PaymentMethodDetailsIdealBic $bic;
}
