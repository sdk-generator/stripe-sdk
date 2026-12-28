<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Issuing\Authorization;
use \StripeSDK\DTOs\Treasury\{
    CreditReversal, DebitReversal, InboundTransfer, OutboundPayment, OutboundTransfer, ReceivedCredit, ReceivedDebit
};
use \StripeSDK\Enums\TreasuryTransactionsResourceFlowDetailsType;

final class TreasuryTransactionsResourceFlowDetails extends DTO
{
    public CreditReversal $credit_reversal;

    public DebitReversal $debit_reversal;

    public InboundTransfer $inbound_transfer;

    public Authorization $issuing_authorization;

    public OutboundPayment $outbound_payment;

    public OutboundTransfer $outbound_transfer;

    public ReceivedCredit $received_credit;

    public ReceivedDebit $received_debit;

    #[Required]
    public TreasuryTransactionsResourceFlowDetailsType $type;
}
