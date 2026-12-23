<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPeopleBodyVerificationDocument extends DTO
{
    #[Length(max: 500)]
    public string $back;

    #[Length(max: 500)]
    public string $front;
}
