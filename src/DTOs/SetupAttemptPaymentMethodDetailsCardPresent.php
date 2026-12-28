<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SetupAttemptPaymentMethodDetailsCardPresent extends DTO
{
    public string|PaymentMethod|null $generated_card;

    public ?PaymentMethodDetailsCardPresentOffline $offline;
}
