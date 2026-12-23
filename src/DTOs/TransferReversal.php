<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class TransferReversal extends DTO
{
    #[Required]
    public int $amount;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public string|Refund|null $destination_payment_refund;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'transfer_reversal';

    public string|Refund|null $source_refund;

    #[Required]
    public string|Transfer $transfer;
}
