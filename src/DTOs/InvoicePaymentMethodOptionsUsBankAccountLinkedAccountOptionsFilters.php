<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsFilters\AccountSubcategories;

final class InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsFilters extends DTO
{
    public AccountSubcategories $account_subcategories;
}
