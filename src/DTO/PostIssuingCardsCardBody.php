<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{CancellationReason5, Status23};

final class PostIssuingCardsCardBody extends DTO
{
    public CancellationReason5 $cancellation_reason;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $personalization_design;

    public PostIssuingCardsCardBodyPin $pin;

    public PostIssuingCardsCardBodyShipping $shipping;

    public PostIssuingCardsCardBodySpendingControls $spending_controls;

    public Status23 $status;
}
