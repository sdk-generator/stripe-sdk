<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type49;

final class PaymentFlowsPrivatePaymentMethodsCardPresentCommonWallet extends DTO
{
    #[Required]
    public Type49 $type;
}
