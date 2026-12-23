<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{TreasuryTransactionsResourceBalanceImpact, TreasuryTransactionsResourceFlowDetails};
use \StripeSDK\Enums\Treasury\{TransactionEntryFlowType, TransactionEntryType};

final class TransactionEntry extends DTO
{
    #[Required]
    public TreasuryTransactionsResourceBalanceImpact $balance_impact;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required]
    public int $effective_at;

    #[Required, Length(max: 5000)]
    public string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $flow;

    public ?TreasuryTransactionsResourceFlowDetails $flow_details;

    #[Required]
    public TransactionEntryFlowType $flow_type;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'treasury.transaction_entry';

    #[Required]
    public string|Transaction $transaction;

    #[Required]
    public TransactionEntryType $type;
}
