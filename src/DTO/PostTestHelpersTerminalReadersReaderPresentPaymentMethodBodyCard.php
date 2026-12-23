<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTestHelpersTerminalReadersReaderPresentPaymentMethodBodyCard extends DTO
{
    #[Length(max: 5000)]
    public string $cvc;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Required, Length(max: 5000)]
    public string $number;
}
