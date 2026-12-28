<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CardAllowRedisplay;
use \StripeSDK\Enums\Source\Type;

final class Source extends DTO
{
    public SourceTypeAchCreditTransfer $ach_credit_transfer;

    public SourceTypeAchDebit $ach_debit;

    public SourceTypeAcssDebit $acss_debit;

    public SourceTypeAlipay $alipay;

    public ?CardAllowRedisplay $allow_redisplay;

    public ?int $amount;

    public SourceTypeAuBecsDebit $au_becs_debit;

    public SourceTypeBancontact $bancontact;

    public SourceTypeCard $card;

    public SourceTypeCardPresent $card_present;

    #[Required, Length(max: 5000)]
    public string $client_secret;

    public SourceCodeVerificationFlow $code_verification;

    #[Required]
    public int $created;

    public ?string $currency;

    #[Length(max: 5000)]
    public string $customer;

    public SourceTypeEps $eps;

    #[Required, Length(max: 5000)]
    public string $flow;

    public SourceTypeGiropay $giropay;

    #[Required, Length(max: 5000)]
    public string $id;

    public SourceTypeIdeal $ideal;

    public SourceTypeKlarna $klarna;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    public SourceTypeMultibanco $multibanco;

    #[Wire('object')]
    public const string OBJECT = 'source';

    public ?SourceOwner $owner;

    public SourceTypeP24 $p24;

    public SourceReceiverFlow $receiver;

    public SourceRedirectFlow $redirect;

    public SourceTypeSepaDebit $sepa_debit;

    public SourceTypeSofort $sofort;

    public SourceOrder $source_order;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Required, Length(max: 5000)]
    public string $status;

    public SourceTypeThreeDSecure $three_d_secure;

    #[Required]
    public Type $type;

    #[Length(max: 5000), NullableField]
    public ?string $usage;

    public SourceTypeWechat $wechat;
}
