<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsSepaDebitMandateOptions extends DTO
{
    public string $reference_prefix;
}
