<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class InsightsResourcesPaymentEvaluationPaymentDetails extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?InsightsResourcesPaymentEvaluationMoneyMovementDetails $money_movement_details;

    public ?InsightsResourcesPaymentEvaluationPaymentMethodDetails $payment_method_details;

    public ?InsightsResourcesPaymentEvaluationShipping $shipping_details;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;
}
