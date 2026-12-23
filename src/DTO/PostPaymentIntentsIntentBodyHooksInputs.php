<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentBodyHooksInputs extends DTO
{
    public PostPaymentIntentsIntentBodyHooksInputsTax $tax;
}
