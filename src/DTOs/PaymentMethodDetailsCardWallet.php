<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodDetailsCardWalletType;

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
    public PaymentMethodDetailsCardWalletType $type;

    public PaymentMethodDetailsCardWalletVisaCheckout $visa_checkout;
}
