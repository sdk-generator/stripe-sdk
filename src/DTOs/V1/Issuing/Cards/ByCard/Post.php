<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\ByCard;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post\{Pin, Shipping, SpendingControls};
use \StripeSDK\Enums\CardStatus;
use \StripeSDK\Enums\V1\Issuing\Cards\ByCard\PostCancellationReason;

final class Post extends DTO
{
    public PostCancellationReason $cancellation_reason;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $personalization_design;

    public Pin $pin;

    public Shipping $shipping;

    public SpendingControls $spending_controls;

    public CardStatus $status;
}
