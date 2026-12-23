<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preferred;

final class PostPaymentMethodsBodyCardOption1Networks extends DTO
{
    public Preferred $preferred;
}
