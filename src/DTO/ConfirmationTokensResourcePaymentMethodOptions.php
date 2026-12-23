<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConfirmationTokensResourcePaymentMethodOptions extends DTO
{
    public ?ConfirmationTokensResourcePaymentMethodOptionsResourceCard $card;
}
