<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AllowRedirects;

final class PaymentFlowsAutomaticPaymentMethodsPaymentIntent extends DTO
{
    public AllowRedirects $allow_redirects;

    #[Required]
    public bool $enabled;
}
