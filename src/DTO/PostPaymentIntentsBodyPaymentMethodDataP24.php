<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank4;

final class PostPaymentIntentsBodyPaymentMethodDataP24 extends DTO
{
    public Bank4 $bank;
}
