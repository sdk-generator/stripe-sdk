<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\HostedPaymentMethodSave;

final class PostAccountsBodySettingsInvoices extends DTO
{
    public HostedPaymentMethodSave $hosted_payment_method_save;
}
