<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PaymentIntentAmountDetailsLineItem extends DTO
{
    public ?int $discount_amount;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'payment_intent_amount_details_line_item';

    public ?PaymentFlowsAmountDetailsResourceLineItemsListResourceLineItemResourcePaymentMethodOptions $payment_method_options;

    #[Length(max: 5000), NullableField]
    public ?string $product_code;

    #[Required, Length(max: 5000)]
    public string $product_name;

    #[Required]
    public int $quantity;

    public ?PaymentFlowsAmountDetailsResourceLineItemsListResourceLineItemResourceTax $tax;

    #[Required]
    public int $unit_cost;

    #[Length(max: 5000), NullableField]
    public ?string $unit_of_measure;
}
