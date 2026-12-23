<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type53;

final class PaymentMethodDetailsCardWallet extends DTO
{
    public stdClass $amex_express_checkout;

    public stdClass $apple_pay;

    #[Length(max: 5000), NullableField]
    public ?string $dynamic_last4;

    public stdClass $google_pay;

    public PaymentMethodDetailsCardWalletLink $link;

    public PaymentMethodDetailsCardWalletMasterpass $masterpass;

    public stdClass $samsung_pay;

    #[Required]
    public Type53 $type;

    public PaymentMethodDetailsCardWalletVisaCheckout $visa_checkout;
}
