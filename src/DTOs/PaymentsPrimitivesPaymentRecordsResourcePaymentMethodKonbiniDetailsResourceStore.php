<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentFlowsPrivatePaymentMethodsKonbiniDetailsResourceStoreChain;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodKonbiniDetailsResourceStore extends DTO
{
    public ?PaymentFlowsPrivatePaymentMethodsKonbiniDetailsResourceStoreChain $chain;
}
