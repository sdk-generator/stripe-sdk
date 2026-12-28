<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Identity\VerificationSessionArray;

final class Response200 extends DTO
{
    #[Required]
    public VerificationSessionArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/identity/verification_sessions'), Length(max: 5000)]
    public string $url;
}
