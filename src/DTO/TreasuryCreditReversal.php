<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Network7, Status45};

final class TreasuryCreditReversal extends DTO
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
    public Network7 $network;

    #[Wire('object')]
    public const string OBJECT = 'treasury.credit_reversal';

    #[Required, Length(max: 5000)]
    public string $received_credit;

    #[Required]
    public Status45 $status;

    #[Required]
    public TreasuryReceivedCreditsResourceStatusTransitions $status_transitions;

    public string|TreasuryTransaction|null $transaction;
}
