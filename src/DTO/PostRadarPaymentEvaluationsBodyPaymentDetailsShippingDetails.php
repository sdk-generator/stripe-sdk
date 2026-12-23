<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyPaymentDetailsShippingDetails extends DTO
{
    public PostRadarPaymentEvaluationsBodyPaymentDetailsShippingDetailsAddress $address;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
