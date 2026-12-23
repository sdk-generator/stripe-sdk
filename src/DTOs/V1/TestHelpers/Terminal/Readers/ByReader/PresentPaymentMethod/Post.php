<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\Post\{
    Card, CardPresent, InteracPresent
};
use \StripeSDK\Enums\V1\TestHelpers\Terminal\Readers\ByReader\PresentPaymentMethod\PostType;

final class Post extends DTO
{
    public int $amount_tip;

    public Card $card;

    public CardPresent $card_present;

    public StringMap $expand;

    public InteracPresent $interac_present;

    public PostType $type;
}
