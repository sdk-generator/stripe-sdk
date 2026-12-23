<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BalanceTransactionFeeDetails;
use \StripeSDK\DTOs\Issuing\{Authorization, Dispute as Dispute2, Transaction};
use \StripeSDK\Enums\{BalanceTransactionBalanceType, BalanceTransactionType};

final class BalanceTransaction extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $available_on;

    #[Required]
    public BalanceTransactionBalanceType $balance_type;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?float $exchange_rate;

    #[Required]
    public int $fee;

    #[Required]
    public BalanceTransactionFeeDetails $fee_details;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public int $net;

    #[Wire('object')]
    public const string OBJECT = 'balance_transaction';

    #[Required, Length(max: 5000)]
    public string $reporting_category;

    #[Discriminator('object')]
    public string|ApplicationFee|Charge|ConnectCollectionTransfer|CustomerCashBalanceTransaction|Dispute|FeeRefund|Authorization|Dispute2|Transaction|Payout|Refund|ReserveTransaction|TaxDeductedAtSource|Topup|Transfer|TransferReversal|null $source;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required]
    public BalanceTransactionType $type;
}
