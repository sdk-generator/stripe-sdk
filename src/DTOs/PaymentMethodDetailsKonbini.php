<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsKonbini extends DTO
{
    public ?PaymentFlowsPrivatePaymentMethodsKonbiniDetailsResourceStore $store;
}
