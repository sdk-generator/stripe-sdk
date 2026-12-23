<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebitOption1MandateOptions extends DTO
{
    public string $reference_prefix;
}
