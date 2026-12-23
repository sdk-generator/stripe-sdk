<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyCompanyRepresentativeDeclaration extends DTO
{
    public int $date;

    public string $ip;

    #[Length(max: 5000)]
    public string $user_agent;
}
