<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPayments;

use \SDKRuntime\Models\DTO;

final class DeclineOn extends DTO
{
    public bool $avs_failure;

    public bool $cvc_failure;
}
