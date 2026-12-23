<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsBacsDebitMandateOptions extends DTO
{
    public string $reference_prefix;
}
