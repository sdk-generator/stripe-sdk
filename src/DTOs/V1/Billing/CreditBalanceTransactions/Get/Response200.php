<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditBalanceTransactions\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetBillingCreditBalanceTransactionsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetBillingCreditBalanceTransactionsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/billing/credit_grants'), Length(max: 5000)]
    public string $url;
}
