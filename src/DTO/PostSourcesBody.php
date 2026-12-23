<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Flow, Usage2};

final class PostSourcesBody extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 500)]
    public string $customer;

    public StringMap $expand;

    #[Length(max: 5000)]
    public Flow $flow;

    public PostSourcesBodyMandate $mandate;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $original_source;

    public PostSourcesBodyOwner $owner;

    public PostSourcesBodyReceiver $receiver;

    public PostSourcesBodyRedirect $redirect;

    public PostSourcesBodySourceOrder $source_order;

    #[Length(max: 5000)]
    public string $statement_descriptor;

    #[Length(max: 5000)]
    public string $token;

    #[Length(max: 5000)]
    public string $type;

    #[Length(max: 5000)]
    public Usage2 $usage;
}
