<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AutomaticTax\Liability;

final class AutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public Liability $liability;
}
