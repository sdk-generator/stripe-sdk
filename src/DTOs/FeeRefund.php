<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class FeeRefund extends DTO
{
    #[Required]
    public int $amount;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required]
    public string|ApplicationFee $fee;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'fee_refund';
}
