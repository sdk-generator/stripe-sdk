<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\PaymentDetails\{
    MoneyMovementDetails, PaymentMethodDetails, ShippingDetails
};

final class PaymentDetails extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public MoneyMovementDetails $money_movement_details;

    #[Required]
    public PaymentMethodDetails $payment_method_details;

    public ShippingDetails $shipping_details;

    #[Length(max: 5000)]
    public string $statement_descriptor;
}
