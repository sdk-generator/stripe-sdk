<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{DirectoryServer, MessageCategory, Reason14, Submit};

final class PostThreeDSecureAuthenticationsBody extends DTO
{
    public PostThreeDSecureAuthenticationsBodyAcquirerDetails $acquirer_details;

    public int $amount;

    #[Required]
    public PostThreeDSecureAuthenticationsBodyChannel $channel;

    public string $currency;

    public DirectoryServer $directory_server;

    public StringMap $expand;

    public PostThreeDSecureAuthenticationsBodyFlowPreference $flow_preference;

    public PostThreeDSecureAuthenticationsBodyFutureUsage $future_usage;

    #[Required]
    public MessageCategory $message_category;

    public string|stdClass $metadata;

    #[Length(max: 255)]
    public string $payment_method;

    public PostThreeDSecureAuthenticationsBodyPaymentMethodData $payment_method_data;

    public Reason14 $reason;

    public PostThreeDSecureAuthenticationsBodyShippingAddress $shipping_address;

    public Submit $submit;
}
