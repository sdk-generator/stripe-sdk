<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\DisputePaymentMethodDetailsType;

final class DisputePaymentMethodDetails extends DTO
{
    public DisputePaymentMethodDetailsAmazonPay $amazon_pay;

    public DisputePaymentMethodDetailsCard $card;

    public DisputePaymentMethodDetailsKlarna $klarna;

    public DisputePaymentMethodDetailsPaypal $paypal;

    #[Required]
    public DisputePaymentMethodDetailsType $type;
}
