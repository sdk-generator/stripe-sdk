<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\LinkedAccounts\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetLinkedAccountsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetLinkedAccountsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/financial_connections/accounts'), Length(max: 5000)]
    public string $url;
}
