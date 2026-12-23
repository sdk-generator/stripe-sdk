<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentLinksBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked;

final class PostPaymentLinksBodyPaymentMethodOptionsCardRestrictions extends DTO
{
    public PostPaymentLinksBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked $brands_blocked;
}
