<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post;

/**
 * financial_addresses
 *
 * Contains Features that add FinancialAddresses to the FinancialAccount.
 */
final class FinancialAddressesDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post\FinancialAddresses\AddressesAbaDTO $aba;
}
