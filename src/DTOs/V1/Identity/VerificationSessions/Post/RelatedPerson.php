<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RelatedPerson extends DTO
{
    #[Required, Length(max: 5000)]
    public string $account;

    #[Required, Length(max: 5000)]
    public string $person;
}
