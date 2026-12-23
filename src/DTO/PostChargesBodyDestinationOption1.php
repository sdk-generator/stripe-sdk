<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostChargesBodyDestinationOption1 extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    public int $amount;
}
