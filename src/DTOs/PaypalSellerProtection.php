<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaypalSellerProtectionDisputeCategories;
use \StripeSDK\Enums\PaypalSellerProtectionStatus;

final class PaypalSellerProtection extends DTO
{
    public ?PaypalSellerProtectionDisputeCategories $dispute_categories;

    #[Required]
    public PaypalSellerProtectionStatus $status;
}
