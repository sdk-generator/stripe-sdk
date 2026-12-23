<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentFlowsPrivatePaymentMethodsKlarnaPaymentIntentAmountDetailsLineItemPaymentMethodOptions extends DTO
{
    #[Length(max: 2048), NullableField]
    public ?string $image_url;

    #[Length(max: 2048), NullableField]
    public ?string $product_url;

    #[Length(max: 255), NullableField]
    public ?string $reference;

    #[Length(max: 2048), NullableField]
    public ?string $subscription_reference;
}
