<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure\NetworkOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CbAvalgo;

final class CartesBancaires extends DTO
{
    #[Required]
    public CbAvalgo $cb_avalgo;

    #[Length(max: 4)]
    public string $cb_exemption;

    public int $cb_score;
}
