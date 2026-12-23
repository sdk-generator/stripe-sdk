<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyCustomTextTermsOfServiceAcceptanceOption1 extends DTO
{
    #[Required, Length(max: 1200)]
    public string $message;
}
