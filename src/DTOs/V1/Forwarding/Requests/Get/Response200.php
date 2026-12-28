<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Forwarding\Requests\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Forwarding\RequestArray;

final class Response200 extends DTO
{
    #[Required]
    public RequestArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
