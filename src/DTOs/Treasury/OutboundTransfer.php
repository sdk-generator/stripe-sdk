<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\{
    OutboundTransfersPaymentMethodDetails, TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetails,
    TreasuryOutboundTransfersResourceReturnedDetails, TreasuryOutboundTransfersResourceStatusTransitions
};
use \StripeSDK\Enums\Treasury\OutboundTransferStatus;

final class OutboundTransfer extends DTO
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

    #[Length(max: 5000), NullableField]
    public ?string $destination_payment_method;

    #[Required]
    public OutboundTransfersPaymentMethodDetails $destination_payment_method_details;

    #[Required]
    public int $expected_arrival_date;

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

    #[Wire('object')]
    public const string OBJECT = 'treasury.outbound_transfer';

    public ?TreasuryOutboundTransfersResourceReturnedDetails $returned_details;

    #[Required, Length(max: 5000)]
    public string $statement_descriptor;

    #[Required]
    public OutboundTransferStatus $status;

    #[Required]
    public TreasuryOutboundTransfersResourceStatusTransitions $status_transitions;

    public ?TreasuryOutboundTransfersResourceOutboundTransferResourceTrackingDetails $tracking_details;

    #[Required]
    public string|Transaction $transaction;
}
