<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    TreasuryReceivedCreditsResourceLinkedFlows, TreasuryReceivedCreditsResourceReversalDetails,
    TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails
};
use \StripeSDK\Enums\Treasury\{ReceivedCreditFailureCode, ReceivedCreditNetwork, ReceivedCreditStatus};

final class ReceivedCredit extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $description;

    public ?ReceivedCreditFailureCode $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_regulatory_receipt_url;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetails $initiating_payment_method_details;

    #[Required]
    public TreasuryReceivedCreditsResourceLinkedFlows $linked_flows;

    #[Required]
    public bool $livemode;

    #[Required]
    public ReceivedCreditNetwork $network;

    #[Wire('object')]
    public const string OBJECT = 'treasury.received_credit';

    public ?TreasuryReceivedCreditsResourceReversalDetails $reversal_details;

    #[Required]
    public ReceivedCreditStatus $status;

    public string|Transaction|null $transaction;
}
