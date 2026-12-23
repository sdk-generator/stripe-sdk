<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\FlowType;

final class TreasuryTransactionsResourceFlowDetails extends DTO
{
    public TreasuryCreditReversal $credit_reversal;

    public TreasuryDebitReversal $debit_reversal;

    public TreasuryInboundTransfer $inbound_transfer;

    public IssuingAuthorization $issuing_authorization;

    public TreasuryOutboundPayment $outbound_payment;

    public TreasuryOutboundTransfer $outbound_transfer;

    public TreasuryReceivedCredit $received_credit;

    public TreasuryReceivedDebit $received_debit;

    #[Required]
    public FlowType $type;
}
