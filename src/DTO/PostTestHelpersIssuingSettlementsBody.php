<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Network11;

final class PostTestHelpersIssuingSettlementsBody extends DTO
{
    #[Required, Length(max: 5000)]
    public string $bin;

    #[Required]
    public int $clearing_date;

    #[Required]
    public string $currency;

    public StringMap $expand;

    public int $interchange_fees_amount;

    #[Required]
    public int $net_total_amount;

    public Network11 $network;

    #[Length(max: 5000)]
    public string $network_settlement_identifier;

    public int $transaction_amount;

    public int $transaction_count;
}
