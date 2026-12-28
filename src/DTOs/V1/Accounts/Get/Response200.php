<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\AccountArray;

final class Response200 extends DTO
{
    #[Required]
    public AccountArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/accounts'), Length(max: 5000)]
    public string $url;
}
