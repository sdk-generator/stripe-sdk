<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AfterCompletion;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Redirect extends DTO
{
    #[Required]
    public string $url;
}
