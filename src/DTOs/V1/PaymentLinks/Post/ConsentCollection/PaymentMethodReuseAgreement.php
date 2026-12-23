<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\ConsentCollection;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentLinks\Post\ConsentCollection\PaymentMethodReuseAgreementPosition;

final class PaymentMethodReuseAgreement extends DTO
{
    #[Required]
    public PaymentMethodReuseAgreementPosition $position;
}
