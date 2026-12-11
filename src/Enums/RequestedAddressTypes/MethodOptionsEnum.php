<?php

declare(strict_types=1);

namespace StripeSDK\Enums\RequestedAddressTypes;

/**
 * Used by:
 * - checkout_customer_balance_bank_transfer_payment_method_options.Requested_address_typesItem
 * - payment_method_options_customer_balance_bank_transfer.Requested_address_typesItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Customer_balance.Bank_transfer.Requested_address_typesItem
 * - V1.PaymentIntents.Post.Payment_method_options.Customer_balance.Bank_transfer.Requested_address_typesItem
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Customer_balance.Bank_transfer.Requested_address_typesItem
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Customer_balance.Bank_transfer.Requested_address_typesItem
 */
enum MethodOptionsEnum: string
{
    case Aba = 'aba';
    case Iban = 'iban';
    case Sepa = 'sepa';
    case SortCode = 'sort_code';
    case Spei = 'spei';
    case Swift = 'swift';
    case Zengin = 'zengin';
}
