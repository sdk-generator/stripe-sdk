<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank4;

final class PaymentMethodP24 extends DTO
{
    public ?Bank4 $bank;
}
