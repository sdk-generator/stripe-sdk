<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked,
    PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked
};

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictions extends DTO
{
    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked $brands_blocked;

    public PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsFundingTypesBlocked $funding_types_blocked;
}
