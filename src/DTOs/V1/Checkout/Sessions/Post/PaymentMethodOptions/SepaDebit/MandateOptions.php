<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\SepaDebit;

use \SDKRuntime\Models\DTO;

final class MandateOptions extends DTO
{
    public string $reference_prefix;
}
