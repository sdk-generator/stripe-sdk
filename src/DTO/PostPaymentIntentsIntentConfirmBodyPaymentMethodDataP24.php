<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank4;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodDataP24 extends DTO
{
    public Bank4 $bank;
}
