<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The bank transfer type that this PaymentIntent is allowed to use for funding Permitted values include: `eu_bank_transfer`, `gb_bank_transfer`, `jp_bank_transfer`, `mx_bank_transfer`, or `us_bank_transfer`.
 *
 * Used by:
 * - checkout_customer_balance_bank_transfer_payment_method_options.Type
 * - customer_balance_resource_cash_balance_transaction_resource_funded_transaction_resource_bank_transfer.Type
 * - payment_intent_next_action_display_bank_transfer_instructions.Type
 * - payment_method_options_customer_balance_bank_transfer.Type
 * - V1.Checkout.Sessions.Post.Payment_method_options.Customer_balance.Bank_transfer.Type
 * - V1.Customers.ByCustomer.FundingInstructions.Post.Bank_transfer.Type
 * - V1.PaymentIntents.Post.Payment_method_options.Customer_balance.Bank_transfer.Type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Customer_balance.Bank_transfer.Type
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Customer_balance.Bank_transfer.Type
 */
enum MethodOptionsEnum: string
{
    case EuBankTransfer = 'eu_bank_transfer';
    case GbBankTransfer = 'gb_bank_transfer';
    case JpBankTransfer = 'jp_bank_transfer';
    case MxBankTransfer = 'mx_bank_transfer';
    case UsBankTransfer = 'us_bank_transfer';
}
