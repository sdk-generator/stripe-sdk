<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictions\{
    BrandsBlocked, FundingTypesBlocked
};

final class PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictions extends DTO
{
    public BrandsBlocked $brands_blocked;

    public FundingTypesBlocked $funding_types_blocked;
}
