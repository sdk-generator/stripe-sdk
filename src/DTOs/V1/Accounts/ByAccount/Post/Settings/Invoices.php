<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\AccountInvoicesSettingsHostedPaymentMethodSave;

final class Invoices extends DTO
{
    public StringMap|string $default_account_tax_ids;

    public AccountInvoicesSettingsHostedPaymentMethodSave $hosted_payment_method_save;
}
