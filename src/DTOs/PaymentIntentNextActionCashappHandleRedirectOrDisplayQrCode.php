<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionCashappHandleRedirectOrDisplayQrCode extends DTO
{
    #[Required, Length(max: 5000)]
    public string $hosted_instructions_url;

    #[Required, Length(max: 5000)]
    public string $mobile_auth_url;

    #[Required]
    public PaymentIntentNextActionCashappQrCode $qr_code;
}
