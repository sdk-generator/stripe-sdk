<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - financial_connections.account.Supported_payment_method_typesItem
 */
enum SupportedPaymentMethodTypesEnum: string
{
    case Link = 'link';
    case UsBankAccount = 'us_bank_account';
}
