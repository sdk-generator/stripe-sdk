<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - bank_connections_resource_link_account_session_filters.Account_subcategoriesItem
 * - V1.FinancialConnections.Sessions.Post.Filters.Account_subcategoriesItem
 * - V1.LinkAccountSessions.Post.Filters.Account_subcategoriesItem
 */
enum AccountSubcategoriesEnum: string
{
    case Checking = 'checking';
    case CreditCard = 'credit_card';
    case LineOfCredit = 'line_of_credit';
    case Mortgage = 'mortgage';
    case Savings = 'savings';
}
