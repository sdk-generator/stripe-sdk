<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type47;

final class PaymentFlowsPrivatePaymentMethodsCardPresentCommonWallet extends DTO
{
    #[Required]
    public Type47 $type;
}
