<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsBodyPaymentMethodOptionsBacsDebitMandateOptions extends DTO
{
    public string $reference_prefix;
}
