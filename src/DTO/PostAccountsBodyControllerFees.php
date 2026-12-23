<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type3;

final class PostAccountsBodyControllerFees extends DTO
{
    public Type3 $payer;
}
