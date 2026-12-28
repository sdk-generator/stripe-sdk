<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ThreeDSecure\AuthenticationArray;

final class Response200 extends DTO
{
    #[Required]
    public AuthenticationArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/three_d_secure/authentications'), Length(max: 5000)]
    public string $url;
}
