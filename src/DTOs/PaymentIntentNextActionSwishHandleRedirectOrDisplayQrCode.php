<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionSwishHandleRedirectOrDisplayQrCode extends DTO
{
    #[Required, Length(max: 5000)]
    public string $hosted_instructions_url;

    #[Required]
    public PaymentIntentNextActionSwishQrCode $qr_code;
}
