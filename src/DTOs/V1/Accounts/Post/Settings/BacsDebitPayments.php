<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

use \SDKRuntime\Models\DTO;

final class BacsDebitPayments extends DTO
{
    public string $display_name;
}
