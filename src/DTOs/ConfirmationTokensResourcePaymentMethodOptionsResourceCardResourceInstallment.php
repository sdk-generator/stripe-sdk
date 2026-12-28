<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConfirmationTokensResourcePaymentMethodOptionsResourceCardResourceInstallment extends DTO
{
    public PaymentMethodDetailsCardInstallmentsPlan $plan;
}
