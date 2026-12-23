<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\Post\AutomaticPaymentMethodsAllowRedirects;

final class AutomaticPaymentMethods extends DTO
{
    public AutomaticPaymentMethodsAllowRedirects $allow_redirects;

    #[Required]
    public bool $enabled;
}
