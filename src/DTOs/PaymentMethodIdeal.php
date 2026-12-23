<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Bank3, Bic};

final class PaymentMethodIdeal extends DTO
{
    public ?Bank3 $bank;

    public ?Bic $bic;
}
