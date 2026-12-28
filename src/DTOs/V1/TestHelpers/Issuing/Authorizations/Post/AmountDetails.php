<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Models\DTO;

final class AmountDetails extends DTO
{
    public int $atm_fee;

    public int $cashback_amount;
}
