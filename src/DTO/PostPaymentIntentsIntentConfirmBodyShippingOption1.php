<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentConfirmBodyShippingOption1 extends DTO
{
    #[Required]
    public PostPaymentIntentsIntentConfirmBodyShippingOption1Address $address;

    #[Length(max: 5000)]
    public string $carrier;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone;

    #[Length(max: 5000)]
    public string $tracking_number;
}
