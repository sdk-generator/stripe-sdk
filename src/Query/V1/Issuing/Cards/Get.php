<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Issuing\Cards;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Issuing\Cards\Get\Query\Created\Option1;
use \StripeSDK\Enums\{CardStatus, CardType};

final class Get extends QueryParams
{
    #[Length(max: 5000)]
    public string $cardholder;

    public int|Option1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public int $exp_month;

    public int $exp_year;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $last4;

    public int $limit;

    #[Length(max: 5000)]
    public string $personalization_design;

    #[Length(max: 5000)]
    public string $starting_after;

    public CardStatus $status;

    public CardType $type;
}
