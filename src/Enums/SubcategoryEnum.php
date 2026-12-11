<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * If `category` is `cash`, one of:
 *
 *  - `checking`
 *  - `savings`
 *  - `other`
 *
 * If `category` is `credit`, one of:
 *
 *  - `mortgage`
 *  - `line_of_credit`
 *  - `credit_card`
 *  - `other`
 *
 * If `category` is `investment` or `other`, this will be `other`.
 *
 * Used by:
 * - financial_connections.account.Subcategory
 */
enum SubcategoryEnum: string
{
    case Checking = 'checking';
    case CreditCard = 'credit_card';
    case LineOfCredit = 'line_of_credit';
    case Mortgage = 'mortgage';
    case Other = 'other';
    case Savings = 'savings';
}
