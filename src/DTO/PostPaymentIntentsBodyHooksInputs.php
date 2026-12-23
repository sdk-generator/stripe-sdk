<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyHooksInputs extends DTO
{
    public PostPaymentIntentsBodyHooksInputsTax $tax;
}
