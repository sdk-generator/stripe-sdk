<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyPaymentDetails extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public PostRadarPaymentEvaluationsBodyPaymentDetailsMoneyMovementDetails $money_movement_details;

    #[Required]
    public PostRadarPaymentEvaluationsBodyPaymentDetailsPaymentMethodDetails $payment_method_details;

    public PostRadarPaymentEvaluationsBodyPaymentDetailsShippingDetails $shipping_details;

    #[Length(max: 5000)]
    public string $statement_descriptor;
}
