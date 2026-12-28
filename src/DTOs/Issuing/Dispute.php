<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{BalanceTransactionArray, StringMap};
use \StripeSDK\DTOs\{IssuingDisputeEvidence, IssuingDisputeTreasury};
use \StripeSDK\Enums\DisputeLossReason;
use \StripeSDK\Enums\Issuing\DisputeStatus;

final class Dispute extends DTO
{
    #[Required]
    public int $amount;

    public ?BalanceTransactionArray $balance_transactions;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required]
    public IssuingDisputeEvidence $evidence;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public DisputeLossReason $loss_reason;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'issuing.dispute';

    #[Required]
    public DisputeStatus $status;

    #[Required]
    public string|Transaction $transaction;

    public ?IssuingDisputeTreasury $treasury;
}
