<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationReports\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetIdentityVerificationReportsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetIdentityVerificationReportsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/identity/verification_reports'), Length(max: 5000)]
    public string $url;
}
