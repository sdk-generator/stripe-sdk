<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    TreasuryReceivedDebitsResourceDebitReversalLinkedFlows, TreasuryReceivedDebitsResourceStatusTransitions
};
use \StripeSDK\Enums\Treasury\{DebitReversalNetwork, DebitReversalStatus};

final class DebitReversal extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_regulatory_receipt_url;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?TreasuryReceivedDebitsResourceDebitReversalLinkedFlows $linked_flows;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required]
    public DebitReversalNetwork $network;

    #[Wire('object')]
    public const string OBJECT = 'treasury.debit_reversal';

    #[Required, Length(max: 5000)]
    public string $received_debit;

    #[Required]
    public DebitReversalStatus $status;

    #[Required]
    public TreasuryReceivedDebitsResourceStatusTransitions $status_transitions;

    public string|Transaction|null $transaction;
}
