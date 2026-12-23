<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Bank3;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataIdeal extends DTO
{
    #[Length(max: 5000)]
    public Bank3 $bank;
}
