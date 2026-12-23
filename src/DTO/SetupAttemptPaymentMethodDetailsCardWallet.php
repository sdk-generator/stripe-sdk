<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type64;

final class SetupAttemptPaymentMethodDetailsCardWallet extends DTO
{
    public stdClass $apple_pay;

    public stdClass $google_pay;

    #[Required]
    public Type64 $type;
}
