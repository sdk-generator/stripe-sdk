<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Settlements;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Settlements\PostNetwork;

final class Post extends DTO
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

    public PostNetwork $network;

    #[Length(max: 5000)]
    public string $network_settlement_identifier;

    public int $transaction_amount;

    public int $transaction_count;
}
