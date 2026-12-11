<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - bank_account.Object
 * - deleted_bank_account.Object
 * - BankAccountDTO4Variant1.Object
 * - BankAccountDTO5Variant1.Object
 * - BankAccountDTO6Variant1.Object
 * - BankAccountDTO7Variant1.Object
 * - BankAccountDTO8Variant1.Object
 * - BankAccountDTO9Variant1.Object
 * - BankAccountDTO10Variant1.Object
 */
enum BankAccountEnum: string
{
    case BankAccount = 'bank_account';
}
