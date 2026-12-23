<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\AccountInvoicesSettingsDefaultAccountTaxIds;
use \StripeSDK\Enums\HostedPaymentMethodSave;

final class AccountInvoicesSettings extends DTO
{
    public ?AccountInvoicesSettingsDefaultAccountTaxIds $default_account_tax_ids;

    public ?HostedPaymentMethodSave $hosted_payment_method_save;
}
