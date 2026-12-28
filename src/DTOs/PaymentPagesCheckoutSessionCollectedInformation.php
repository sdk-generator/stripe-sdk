<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class PaymentPagesCheckoutSessionCollectedInformation extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $business_name;

    #[Length(max: 5000), NullableField]
    public ?string $individual_name;

    public ?PaymentPagesCheckoutSessionCheckoutAddressDetails $shipping_details;
}
