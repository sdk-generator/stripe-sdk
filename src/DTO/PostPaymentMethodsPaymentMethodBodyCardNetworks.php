<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preferred2;

final class PostPaymentMethodsPaymentMethodBodyCardNetworks extends DTO
{
    public Preferred2 $preferred;
}
