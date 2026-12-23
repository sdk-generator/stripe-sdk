<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Sources\Post\{Mandate, Owner, Receiver, Redirect, SourceOrder};
use \StripeSDK\Enums\V1\Sources\{PostFlow, PostUsage};

final class Post extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 500)]
    public string $customer;

    public StringMap $expand;

    #[Length(max: 5000)]
    public PostFlow $flow;

    public Mandate $mandate;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $original_source;

    public Owner $owner;

    public Receiver $receiver;

    public Redirect $redirect;

    public SourceOrder $source_order;

    #[Length(max: 5000)]
    public string $statement_descriptor;

    #[Length(max: 5000)]
    public string $token;

    #[Length(max: 5000)]
    public string $type;

    #[Length(max: 5000)]
    public PostUsage $usage;
}
