<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IssuingDisputeBalanceTransactions, StringMap};
use \StripeSDK\Enums\{LossReason, Status25};

final class IssuingDispute extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingDisputeBalanceTransactions $balance_transactions;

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

    public LossReason $loss_reason;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'issuing.dispute';

    #[Required]
    public Status25 $status;

    #[Required]
    public string|IssuingTransaction $transaction;

    public ?IssuingDisputeTreasury $treasury;
}
