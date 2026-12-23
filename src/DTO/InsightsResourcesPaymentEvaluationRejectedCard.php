<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AddressLine1Check, Reason6};

final class InsightsResourcesPaymentEvaluationRejectedCard extends DTO
{
    #[Required]
    public AddressLine1Check $address_line1_check;

    #[Required]
    public AddressLine1Check $address_postal_code_check;

    #[Required]
    public AddressLine1Check $cvc_check;

    #[Required]
    public Reason6 $reason;
}
