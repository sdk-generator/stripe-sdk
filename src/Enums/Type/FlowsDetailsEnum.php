<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the source flow that originated the ReceivedCredit.
 *
 * Used by:
 * - treasury_received_credits_resource_source_flows_details.Type
 * - V1.Treasury.ReceivedCredits.Get.Query.Linked_flows.Source_flow_type
 */
enum FlowsDetailsEnum: string
{
    case CreditReversal = 'credit_reversal';
    case Other = 'other';
    case OutboundPayment = 'outbound_payment';
    case OutboundTransfer = 'outbound_transfer';
    case Payout = 'payout';
}
