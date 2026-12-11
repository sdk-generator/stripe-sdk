<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The funding method type to be used when there are not enough funds in the customer balance. Permitted values include: `bank_transfer`.
 *
 * Used by:
 * - checkout_customer_balance_payment_method_options.Funding_type
 * - funding_instructions.Funding_type
 * - invoice_payment_method_options_customer_balance.Funding_type
 * - payment_method_options_customer_balance.Funding_type
 * - V1.Checkout.Sessions.Post.Payment_method_options.Customer_balance.Funding_type
 * - V1.Customers.ByCustomer.FundingInstructions.Post.Funding_type
 * - V1.PaymentIntents.Post.Payment_method_options.Customer_balance.Funding_type
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Customer_balance.Funding_type
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Customer_balance.Funding_type
 */
enum FundingTypeEnum: string
{
    case BankTransfer = 'bank_transfer';
}
