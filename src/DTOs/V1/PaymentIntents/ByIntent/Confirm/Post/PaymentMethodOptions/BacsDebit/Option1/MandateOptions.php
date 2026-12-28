<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\BacsDebit\Option1;

use \SDKRuntime\Models\DTO;

final class MandateOptions extends DTO
{
    public string $reference_prefix;
}
