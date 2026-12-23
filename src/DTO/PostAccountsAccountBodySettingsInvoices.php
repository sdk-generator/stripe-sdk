<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\HostedPaymentMethodSave;

final class PostAccountsAccountBodySettingsInvoices extends DTO
{
    public StringMap|string $default_account_tax_ids;

    public HostedPaymentMethodSave $hosted_payment_method_save;
}
