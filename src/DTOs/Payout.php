<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{PayoutReconciliationStatus, PayoutType};

final class Payout extends DTO
{
    #[Required]
    public int $amount;

    public string|ApplicationFee|null $application_fee;

    public ?int $application_fee_amount;

    #[Required]
    public int $arrival_date;

    #[Required]
    public bool $automatic;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Discriminator('object', ['bank_account' => new Discriminator('deleted', ['true' => DeletedBankAccount::class], whenMissing: BankAccount::class), 'card' => new Discriminator('deleted', ['true' => DeletedCard::class], whenMissing: Card::class)])]
    public string|BankAccount|Card|DeletedBankAccount|DeletedCard|null $destination;

    public string|BalanceTransaction|null $failure_balance_transaction;

    #[Length(max: 5000), NullableField]
    public ?string $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $failure_message;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $method;

    #[Wire('object')]
    public const string OBJECT = 'payout';

    public string|Payout|null $original_payout;

    #[Length(max: 5000), NullableField]
    public ?string $payout_method;

    #[Required]
    public PayoutReconciliationStatus $reconciliation_status;

    public string|Payout|null $reversed_by;

    #[Required, Length(max: 5000)]
    public string $source_type;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Required, Length(max: 5000)]
    public string $status;

    public ?PayoutsTraceId $trace_id;

    #[Required]
    public PayoutType $type;
}
