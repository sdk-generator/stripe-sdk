<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsMobilepay extends DTO
{
    public ?InternalCard $card;
}
