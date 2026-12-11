<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountHolderType;

/**
 * Account holder type: individual or company.
 *
 * Used by:
 * - inbound_transfers_payment_method_details_us_bank_account.Account_holder_type
 * - issuing.cardholder.Type
 * - outbound_payments_payment_method_details_us_bank_account.Account_holder_type
 * - outbound_transfers_payment_method_details_us_bank_account.Account_holder_type
 * - payment_method_details_ach_debit.Account_holder_type
 * - payment_method_details_payment_record_us_bank_account.Account_holder_type
 * - payment_method_details_us_bank_account.Account_holder_type
 * - payment_method_us_bank_account.Account_holder_type
 * - BankAccountDTO4Variant1.Account_holder_type
 * - BankAccountDTO5Variant1.Account_holder_type
 * - BankAccountDTO6Variant1.Account_holder_type
 * - BankAccountDTO7Variant1.Account_holder_type
 * - and 19 more
 */
enum BankAccountEnum: string
{
    case Company = 'company';
    case Individual = 'individual';
}
