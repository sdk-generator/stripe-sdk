<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyHooks extends DTO
{
    public PostPaymentIntentsBodyHooksInputs $inputs;
}
