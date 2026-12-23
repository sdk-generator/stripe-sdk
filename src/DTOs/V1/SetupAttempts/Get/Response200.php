<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupAttempts\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetSetupAttemptsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetSetupAttemptsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/setup_attempts'), Length(max: 5000)]
    public string $url;
}
