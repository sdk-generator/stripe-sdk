<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    TreasuryReceivedDebitsResourceLinkedFlows, TreasuryReceivedDebitsResourceReversalDetails,
    TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails
};
use \StripeSDK\Enums\Treasury\{ReceivedDebitFailureCode, ReceivedDebitNetwork, ReceivedDebitStatus};

final class ReceivedDebit extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $description;

    public ?ReceivedDebitFailureCode $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_regulatory_receipt_url;

    #[Required, Length(max: 5000)]
    public string $id;

    public TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails $initiating_payment_method_details;

    #[Required]
    public TreasuryReceivedDebitsResourceLinkedFlows $linked_flows;

    #[Required]
    public bool $livemode;

    #[Required]
    public ReceivedDebitNetwork $network;

    #[Wire('object')]
    public const string OBJECT = 'treasury.received_debit';

    public ?TreasuryReceivedDebitsResourceReversalDetails $reversal_details;

    #[Required]
    public ReceivedDebitStatus $status;

    public string|Transaction|null $transaction;
}
