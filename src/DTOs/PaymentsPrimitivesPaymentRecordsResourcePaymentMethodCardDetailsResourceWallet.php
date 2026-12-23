<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceWallet extends DTO
{
    public PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceWalletResourceApplePay $apple_pay;

    #[Length(max: 5000)]
    public string $dynamic_last4;

    public stdClass $google_pay;

    public stdClass $link;

    #[Required, Length(max: 5000)]
    public string $type;
}
