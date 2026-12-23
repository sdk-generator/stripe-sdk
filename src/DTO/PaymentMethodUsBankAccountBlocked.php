<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{NetworkCode, Reason10};

final class PaymentMethodUsBankAccountBlocked extends DTO
{
    public ?NetworkCode $network_code;

    public ?Reason10 $reason;
}
