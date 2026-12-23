<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersConfirmationTokensBodyPaymentMethodOptionsCard extends DTO
{
    public PostTestHelpersConfirmationTokensBodyPaymentMethodOptionsCardInstallments $installments;
}
