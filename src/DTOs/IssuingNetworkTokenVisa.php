<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class IssuingNetworkTokenVisa extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $card_reference_id;

    #[Required, Length(max: 5000)]
    public string $token_reference_id;

    #[Required, Length(max: 5000)]
    public string $token_requestor_id;

    #[Length(max: 5000)]
    public string $token_risk_score;
}
