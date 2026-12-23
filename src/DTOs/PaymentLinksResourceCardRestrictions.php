<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentLinksResourceCardRestrictionsBrandsBlocked;

final class PaymentLinksResourceCardRestrictions extends DTO
{
    #[Required]
    public PaymentLinksResourceCardRestrictionsBrandsBlocked $brands_blocked;
}
