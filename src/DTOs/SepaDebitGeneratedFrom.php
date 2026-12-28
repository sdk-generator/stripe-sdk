<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SepaDebitGeneratedFrom extends DTO
{
    public string|Charge|null $charge;

    public string|SetupAttempt|null $setup_attempt;
}
