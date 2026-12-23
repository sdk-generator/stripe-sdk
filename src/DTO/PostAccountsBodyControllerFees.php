<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Payer2;

final class PostAccountsBodyControllerFees extends DTO
{
    public Payer2 $payer;
}
