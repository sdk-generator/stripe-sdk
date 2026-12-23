<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostIssuingDisputesBodyTreasury extends DTO
{
    #[Required, Length(max: 5000)]
    public string $received_debit;
}
