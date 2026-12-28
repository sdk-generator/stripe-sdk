<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\AccountInvoicesSettings\DefaultAccountTaxIds;
use \StripeSDK\Enums\AccountInvoicesSettingsHostedPaymentMethodSave;

final class AccountInvoicesSettings extends DTO
{
    public ?DefaultAccountTaxIds $default_account_tax_ids;

    public ?AccountInvoicesSettingsHostedPaymentMethodSave $hosted_payment_method_save;
}
