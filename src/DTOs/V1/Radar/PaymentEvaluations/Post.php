<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post\{ClientDeviceMetadataDetails, CustomerDetails, PaymentDetails};

final class Post extends DTO
{
    public ClientDeviceMetadataDetails $client_device_metadata_details;

    #[Required]
    public CustomerDetails $customer_details;

    public StringMap $expand;

    public StringMap $metadata;

    #[Required]
    public PaymentDetails $payment_details;
}
