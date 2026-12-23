<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsPrivatePaymentMethodsCardPresentCommonWalletType;

final class PaymentFlowsPrivatePaymentMethodsCardPresentCommonWallet extends DTO
{
    #[Required]
    public PaymentFlowsPrivatePaymentMethodsCardPresentCommonWalletType $type;
}
