<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\BacsDebit\MandateOptions;

final class BacsDebit extends DTO
{
    public MandateOptions $mandate_options;
}
