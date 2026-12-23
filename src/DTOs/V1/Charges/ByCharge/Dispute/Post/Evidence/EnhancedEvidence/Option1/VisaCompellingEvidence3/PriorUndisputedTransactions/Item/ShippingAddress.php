<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\Option1\VisaCompellingEvidence3\PriorUndisputedTransactions\Item;

use \SDKRuntime\Models\DTO;

final class ShippingAddress extends DTO
{
    public string $city;

    public string $country;

    public string $line1;

    public string $line2;

    public string $postal_code;

    public string $state;
}
