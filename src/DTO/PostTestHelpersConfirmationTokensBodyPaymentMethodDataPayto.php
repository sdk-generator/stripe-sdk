<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodDataPayto extends DTO
{
    #[Length(max: 5000)]
    public string $account_number;

    #[Length(max: 5000)]
    public string $bsb_number;

    #[Length(max: 5000)]
    public string $pay_id;
}
