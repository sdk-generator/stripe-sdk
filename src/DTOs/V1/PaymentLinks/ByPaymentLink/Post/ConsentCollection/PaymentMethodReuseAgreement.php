<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ConsentCollection;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\ConsentCollection\PaymentMethodReuseAgreementPosition;

final class PaymentMethodReuseAgreement extends DTO
{
    #[Required]
    public PaymentMethodReuseAgreementPosition $position;
}
