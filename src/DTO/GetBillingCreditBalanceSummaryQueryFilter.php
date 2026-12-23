<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type108;

final class GetBillingCreditBalanceSummaryQueryFilter extends DTO
{
    public GetBillingCreditBalanceSummaryQueryFilterApplicabilityScope $applicability_scope;

    #[Length(max: 5000)]
    public string $credit_grant;

    #[Required]
    public Type108 $type;
}
