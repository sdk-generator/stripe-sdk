<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\{
    AcquirerDetails, Channel, FlowPreference, FutureUsage, PaymentMethodData, ShippingAddress
};
use \StripeSDK\Enums\{DirectoryServer, MessageCategory, Reason14, Submit};

final class Post extends DTO
{
    public AcquirerDetails $acquirer_details;

    public int $amount;

    #[Required]
    public Channel $channel;

    public string $currency;

    public DirectoryServer $directory_server;

    public StringMap $expand;

    public FlowPreference $flow_preference;

    public FutureUsage $future_usage;

    #[Required]
    public MessageCategory $message_category;

    public string|stdClass $metadata;

    #[Length(max: 255)]
    public string $payment_method;

    public PaymentMethodData $payment_method_data;

    public Reason14 $reason;

    public ShippingAddress $shipping_address;

    public Submit $submit;
}
