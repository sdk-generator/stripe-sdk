<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetFinancialConnectionsAccountsResponse200Data;

final class GetFinancialConnectionsAccountsResponse200 extends DTO
{
    #[Required]
    public GetFinancialConnectionsAccountsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/financial_connections/accounts'), Length(max: 5000)]
    public string $url;
}
