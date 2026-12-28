<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingCardholderIdDocument extends DTO
{
    public string|File|null $back;

    public string|File|null $front;
}
