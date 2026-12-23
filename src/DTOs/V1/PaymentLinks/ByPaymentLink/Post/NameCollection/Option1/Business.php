<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollection\Option1;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Business extends DTO
{
    #[Required]
    public bool $enabled;

    public bool $optional;
}
