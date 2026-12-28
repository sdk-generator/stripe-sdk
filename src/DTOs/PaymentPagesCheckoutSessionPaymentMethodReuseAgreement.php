<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentLinksResourcePaymentMethodReuseAgreementPosition;

final class PaymentPagesCheckoutSessionPaymentMethodReuseAgreement extends DTO
{
    #[Required]
    public PaymentLinksResourcePaymentMethodReuseAgreementPosition $position;
}
