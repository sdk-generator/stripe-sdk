<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Billing\CreditBalanceSummary\Get\Query\Filter\ApplicabilityScope;
use \StripeSDK\Enums\V1\Billing\CreditBalanceSummary\Get\Query\FilterType;

final class Filter extends DTO
{
    public ApplicabilityScope $applicability_scope;

    #[Length(max: 5000)]
    public string $credit_grant;

    #[Required]
    public FilterType $type;
}
