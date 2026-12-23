<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{FlowType, Status51};

final class TreasuryTransaction extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public TreasuryTransactionsResourceBalanceImpact $balance_impact;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $description;

    public ?TreasuryTransactionEntries $entries;

    #[Required, Length(max: 5000)]
    public string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $flow;

    public ?TreasuryTransactionsResourceFlowDetails $flow_details;

    #[Required]
    public FlowType $flow_type;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'treasury.transaction';

    #[Required]
    public Status51 $status;

    #[Required]
    public TreasuryTransactionsResourceAbstractTransactionResourceStatusTransitions $status_transitions;
}
