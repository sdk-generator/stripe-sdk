<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class IssuingCardholderVerification extends DTO
{
    public ?IssuingCardholderIdDocument $document;
}
