<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Settings;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\HostedPaymentMethodSave;

final class Invoices extends DTO
{
    public HostedPaymentMethodSave $hosted_payment_method_save;
}
