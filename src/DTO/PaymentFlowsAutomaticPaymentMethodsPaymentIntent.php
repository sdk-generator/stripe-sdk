<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AmountIncludesIof;

final class PaymentFlowsAutomaticPaymentMethodsPaymentIntent extends DTO
{
    public AmountIncludesIof $allow_redirects;

    #[Required]
    public bool $enabled;
}
