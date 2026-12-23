<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{DirectoryServer, MessageCategory, Outcome2, Reason14, Status43};

final class ThreeDSecureAuthentication extends DTO
{
    public ThreeDSecureStandaloneResourceAcquirerDetails $acquirer_details;

    public int $amount;

    #[Length(max: 5000)]
    public string $challenge_url;

    #[Required]
    public ThreeDSecureStandaloneResourceChannel $channel;

    #[Required]
    public int $created;

    public string $currency;

    #[Required]
    public DirectoryServer $directory_server;

    #[Length(max: 5000)]
    public string $fingerprinting_url;

    public ThreeDSecureStandaloneResourceFlowPreference $flow_preference;

    public ThreeDSecureStandaloneResourceFutureUsage $future_usage;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public MessageCategory $message_category;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'three_d_secure.authentication';

    public Outcome2 $outcome;

    public ThreeDSecureStandaloneResourceOutcomeDetails $outcome_details;

    #[Required]
    public string|PaymentMethod $payment_method;

    public Reason14 $reason;

    public ThreeDSecureStandaloneResourceShippingAddress $shipping_address;

    #[Required]
    public Status43 $status;
}
