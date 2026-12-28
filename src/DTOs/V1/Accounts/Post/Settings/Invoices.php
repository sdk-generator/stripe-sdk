<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AccountInvoicesSettingsHostedPaymentMethodSave;

final class Invoices extends DTO
{
    public AccountInvoicesSettingsHostedPaymentMethodSave $hosted_payment_method_save;
}
