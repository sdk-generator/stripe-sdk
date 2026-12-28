<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaypalSellerProtection\DisputeCategories;
use \StripeSDK\Enums\PaypalSellerProtectionStatus;

final class PaypalSellerProtection extends DTO
{
    public ?DisputeCategories $dispute_categories;

    #[Required]
    public PaypalSellerProtectionStatus $status;
}
