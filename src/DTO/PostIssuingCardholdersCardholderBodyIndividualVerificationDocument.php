<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersCardholderBodyIndividualVerificationDocument extends DTO
{
    #[Length(max: 5000)]
    public string $back;

    #[Length(max: 5000)]
    public string $front;
}
