<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Category3;

final class PaymentFlowsPrivatePaymentMethodsPaypalAmountDetailsLineItemPaymentMethodOptions extends DTO
{
    public Category3 $category;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 5000)]
    public string $sold_by;
}
