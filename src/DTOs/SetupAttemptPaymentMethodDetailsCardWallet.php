<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupAttemptPaymentMethodDetailsCardWalletType;

final class SetupAttemptPaymentMethodDetailsCardWallet extends DTO
{
    public stdClass $apple_pay;

    public stdClass $google_pay;

    #[Required]
    public SetupAttemptPaymentMethodDetailsCardWalletType $type;
}
