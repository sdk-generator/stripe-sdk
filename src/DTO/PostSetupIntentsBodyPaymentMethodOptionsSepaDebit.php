<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsSepaDebit extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsSepaDebitMandateOptions $mandate_options;
}
