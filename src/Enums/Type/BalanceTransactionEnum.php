<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Transaction type: `tax_fund`, `adjustment`, `advance`, `advance_funding`, `anticipation_repayment`, `application_fee`, `application_fee_refund`, `charge`, `climate_order_purchase`, `climate_order_refund`, `connect_collection_transfer`, `contribution`, `inbound_transfer`, `inbound_transfer_reversal`, `issuing_authorization_hold`, `issuing_authorization_release`, `issuing_dispute`, `issuing_dispute_provisional_credit`, `issuing_dispute_provisional_credit_reversal`, `issuing_transaction`, `obligation_outbound`, `obligation_reversal_inbound`, `payment`, `payment_failure_refund`, `payment_network_reserve_hold`, `payment_network_reserve_release`, `payment_refund`, `payment_reversal`, `payment_unreconciled`, `payout`, `payout_cancel`, `payout_failure`, `payout_minimum_balance_hold`, `payout_minimum_balance_release`, `refund`, `refund_failure`, `reserve_transaction`, `reserved_funds`, `reserve_hold`, `reserve_release`, `stripe_fee`, `stripe_fx_fee`, `stripe_balance_payment_debit`, `stripe_balance_payment_debit_reversal`, `tax_fee`, `topup`, `topup_reversal`, `transfer`, `transfer_cancel`, `transfer_failure`, `transfer_refund`, or `fee_credit_funding`. Learn more about [balance transaction types and what they represent](https://stripe.com/docs/reports/balance-transaction-types). To classify transactions for accounting purposes, consider `reporting_category` instead.
 *
 * Used by:
 * - balance_transaction.Type
 */
enum BalanceTransactionEnum: string
{
    case Adjustment = 'adjustment';
    case Advance = 'advance';
    case AdvanceFunding = 'advance_funding';
    case AnticipationRepayment = 'anticipation_repayment';
    case ApplicationFee = 'application_fee';
    case ApplicationFeeRefund = 'application_fee_refund';
    case Charge = 'charge';
    case ClimateOrderPurchase = 'climate_order_purchase';
    case ClimateOrderRefund = 'climate_order_refund';
    case ConnectCollectionTransfer = 'connect_collection_transfer';
    case Contribution = 'contribution';
    case FeeCreditFunding = 'fee_credit_funding';
    case InboundTransfer = 'inbound_transfer';
    case InboundTransferReversal = 'inbound_transfer_reversal';
    case IssuingAuthorizationHold = 'issuing_authorization_hold';
    case IssuingAuthorizationRelease = 'issuing_authorization_release';
    case IssuingDispute = 'issuing_dispute';
    case IssuingDisputeProvisionalCredit = 'issuing_dispute_provisional_credit';
    case IssuingDisputeProvisionalCreditReversal = 'issuing_dispute_provisional_credit_reversal';
    case IssuingTransaction = 'issuing_transaction';
    case ObligationOutbound = 'obligation_outbound';
    case ObligationReversalInbound = 'obligation_reversal_inbound';
    case Payment = 'payment';
    case PaymentFailureRefund = 'payment_failure_refund';
    case PaymentNetworkReserveHold = 'payment_network_reserve_hold';
    case PaymentNetworkReserveRelease = 'payment_network_reserve_release';
    case PaymentRefund = 'payment_refund';
    case PaymentReversal = 'payment_reversal';
    case PaymentUnreconciled = 'payment_unreconciled';
    case Payout = 'payout';
    case PayoutCancel = 'payout_cancel';
    case PayoutFailure = 'payout_failure';
    case PayoutMinimumBalanceHold = 'payout_minimum_balance_hold';
    case PayoutMinimumBalanceRelease = 'payout_minimum_balance_release';
    case Refund = 'refund';
    case RefundFailure = 'refund_failure';
    case ReserveHold = 'reserve_hold';
    case ReserveRelease = 'reserve_release';
    case ReserveTransaction = 'reserve_transaction';
    case ReservedFunds = 'reserved_funds';
    case StripeBalancePaymentDebit = 'stripe_balance_payment_debit';
    case StripeBalancePaymentDebitReversal = 'stripe_balance_payment_debit_reversal';
    case StripeFee = 'stripe_fee';
    case StripeFxFee = 'stripe_fx_fee';
    case TaxFee = 'tax_fee';
    case TaxFund = 'tax_fund';
    case Topup = 'topup';
    case TopupReversal = 'topup_reversal';
    case Transfer = 'transfer';
    case TransferCancel = 'transfer_cancel';
    case TransferFailure = 'transfer_failure';
    case TransferRefund = 'transfer_refund';
}
