<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaypalSellerProtectionDisputeCategories;
use \StripeSDK\Enums\Status33;

final class PaypalSellerProtection extends DTO
{
    public ?PaypalSellerProtectionDisputeCategories $dispute_categories;

    #[Required]
    public Status33 $status;
}
