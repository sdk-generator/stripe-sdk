<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CbAvalgo;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1ThreeDSecureNetworkOptionsCartesBancaires extends DTO
{
    #[Required]
    public CbAvalgo $cb_avalgo;

    #[Length(max: 4)]
    public string $cb_exemption;

    public int $cb_score;
}
