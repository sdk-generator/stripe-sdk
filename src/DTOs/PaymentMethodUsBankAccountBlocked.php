<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentMethodUsBankAccountBlockedNetworkCode, PaymentMethodUsBankAccountBlockedReason};

final class PaymentMethodUsBankAccountBlocked extends DTO
{
    public ?PaymentMethodUsBankAccountBlockedNetworkCode $network_code;

    public ?PaymentMethodUsBankAccountBlockedReason $reason;
}
