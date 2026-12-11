<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Type of the flow that created the Transaction.
 *
 * Used by:
 * - treasury.transaction.Flow_type
 * - treasury.transaction_entry.Flow_type
 * - treasury_transactions_resource_flow_details.Type
 */
enum FlowTypeEnum: string
{
    case CreditReversal = 'credit_reversal';
    case DebitReversal = 'debit_reversal';
    case InboundTransfer = 'inbound_transfer';
    case IssuingAuthorization = 'issuing_authorization';
    case Other = 'other';
    case OutboundPayment = 'outbound_payment';
    case OutboundTransfer = 'outbound_transfer';
    case ReceivedCredit = 'received_credit';
    case ReceivedDebit = 'received_debit';
}
