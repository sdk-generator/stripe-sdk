<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class IssuingNetworkTokenMastercard extends DTO
{
    #[Length(max: 5000)]
    public string $card_reference_id;

    #[Required, Length(max: 5000)]
    public string $token_reference_id;

    #[Required, Length(max: 5000)]
    public string $token_requestor_id;

    #[Length(max: 5000)]
    public string $token_requestor_name;
}
