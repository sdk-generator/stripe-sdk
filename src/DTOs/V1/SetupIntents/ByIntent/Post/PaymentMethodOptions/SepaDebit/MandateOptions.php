<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\SepaDebit;

use \SDKRuntime\Models\DTO;

final class MandateOptions extends DTO
{
    public string $reference_prefix;
}
