<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    InboundTransfers, TreasuryInboundTransfersResourceFailureDetails,
    TreasuryInboundTransfersResourceInboundTransferResourceLinkedFlows,
    TreasuryInboundTransfersResourceInboundTransferResourceStatusTransitions
};
use \StripeSDK\Enums\Treasury\InboundTransferStatus;

final class InboundTransfer extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public bool $cancelable;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?TreasuryInboundTransfersResourceFailureDetails $failure_details;

    #[Required, Length(max: 5000)]
    public string $financial_account;

    #[Length(max: 5000), NullableField]
    public ?string $hosted_regulatory_receipt_url;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public TreasuryInboundTransfersResourceInboundTransferResourceLinkedFlows $linked_flows;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'treasury.inbound_transfer';

    #[Length(max: 5000), NullableField]
    public ?string $origin_payment_method;

    public ?InboundTransfers $origin_payment_method_details;

    public ?bool $returned;

    #[Required, Length(max: 5000)]
    public string $statement_descriptor;

    #[Required]
    public InboundTransferStatus $status;

    #[Required]
    public TreasuryInboundTransfersResourceInboundTransferResourceStatusTransitions $status_transitions;

    public string|Transaction|null $transaction;
}
