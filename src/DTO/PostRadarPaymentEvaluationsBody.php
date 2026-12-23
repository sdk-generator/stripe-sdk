<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostRadarPaymentEvaluationsBody extends DTO
{
    public PostRadarPaymentEvaluationsBodyClientDeviceMetadataDetails $client_device_metadata_details;

    #[Required]
    public PostRadarPaymentEvaluationsBodyCustomerDetails $customer_details;

    public StringMap $expand;

    public StringMap $metadata;

    #[Required]
    public PostRadarPaymentEvaluationsBodyPaymentDetails $payment_details;
}
