<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\Post;

/**
 * tipping
 *
 * Tipping configurations for readers that support on-reader tips.
 */
final class ConfigurationsTippingDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingAedDTO $aed;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingAudDTO $aud;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingCadDTO $cad;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingChfDTO $chf;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingCzkDTO $czk;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingDkkDTO $dkk;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingEurDTO $eur;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingGbpDTO $gbp;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingGipDTO $gip;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingHkdDTO $hkd;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingHufDTO $huf;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingJpyDTO $jpy;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingMxnDTO $mxn;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingMyrDTO $myr;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingNokDTO $nok;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingNzdDTO $nzd;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingPlnDTO $pln;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingRonDTO $ron;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingSekDTO $sek;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingSgdDTO $sgd;
    public \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\TippingUsdDTO $usd;
}
