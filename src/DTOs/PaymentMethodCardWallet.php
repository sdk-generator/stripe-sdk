<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type53;

final class PaymentMethodCardWallet extends DTO
{
    public stdClass $amex_express_checkout;

    public stdClass $apple_pay;

    #[Length(max: 5000), NullableField]
    public ?string $dynamic_last4;

    public stdClass $google_pay;

    public stdClass $link;

    public PaymentMethodCardWalletMasterpass $masterpass;

    public stdClass $samsung_pay;

    #[Required]
    public Type53 $type;

    public PaymentMethodCardWalletVisaCheckout $visa_checkout;
}
