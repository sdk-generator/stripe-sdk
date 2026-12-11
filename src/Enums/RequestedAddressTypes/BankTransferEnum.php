<?php

declare(strict_types=1);

namespace StripeSDK\Enums\RequestedAddressTypes;

/**
 * Used by:
 * - V1.Customers.ByCustomer.FundingInstructions.Post.Bank_transfer.Requested_address_typesItem
 */
enum BankTransferEnum: string
{
    case Iban = 'iban';
    case SortCode = 'sort_code';
    case Spei = 'spei';
    case Zengin = 'zengin';
}
