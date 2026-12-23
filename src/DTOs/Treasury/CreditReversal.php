<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\TreasuryReceivedCreditsResourceStatusTransitions;
use \StripeSDK\Enums\Treasury\{CreditReversalNetwork, CreditReversalStatus};

final class CreditReversal extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_regulatory_receipt_url;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required]
    public CreditReversalNetwork $network;

    #[Wire('object')]
    public const string OBJECT = 'treasury.credit_reversal';

    #[Required, Length(max: 5000)]
    public string $received_credit;

    #[Required]
    public CreditReversalStatus $status;

    #[Required]
    public TreasuryReceivedCreditsResourceStatusTransitions $status_transitions;

    public string|Transaction|null $transaction;
}
