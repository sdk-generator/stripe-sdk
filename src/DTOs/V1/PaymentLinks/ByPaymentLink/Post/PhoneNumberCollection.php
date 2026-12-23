<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PhoneNumberCollection extends DTO
{
    #[Required]
    public bool $enabled;
}
