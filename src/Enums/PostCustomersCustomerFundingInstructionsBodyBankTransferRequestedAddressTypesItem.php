<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PostCustomersCustomerFundingInstructionsBodyBankTransferRequestedAddressTypesItem: string
{
    case Iban = 'iban';
    case SortCode = 'sort_code';
    case Spei = 'spei';
    case Zengin = 'zengin';
}
