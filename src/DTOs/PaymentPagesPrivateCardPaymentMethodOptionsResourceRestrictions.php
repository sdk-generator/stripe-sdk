<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsBrandsBlocked,
    PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked
};

final class PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictions extends DTO
{
    public PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsBrandsBlocked $brands_blocked;

    public PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked $funding_types_blocked;
}
