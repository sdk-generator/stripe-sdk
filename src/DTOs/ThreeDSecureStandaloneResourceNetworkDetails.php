<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ThreeDSecureStandaloneResourceNetworkDetails extends DTO
{
    public ThreeDSecureStandaloneResourceCartesBancaires $cartes_bancaires;
}
