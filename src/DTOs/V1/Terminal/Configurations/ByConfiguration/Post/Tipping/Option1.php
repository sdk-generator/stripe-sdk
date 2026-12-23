<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping\Option1\{
    Aed, Aud, Cad, Chf, Czk, Dkk, Eur, Gbp, Gip, Hkd, Huf, Jpy, Mxn, Myr, Nok, Nzd, Pln, Ron, Sek, Sgd, Usd
};

final class Option1 extends DTO
{
    public Aed $aed;

    public Aud $aud;

    public Cad $cad;

    public Chf $chf;

    public Czk $czk;

    public Dkk $dkk;

    public Eur $eur;

    public Gbp $gbp;

    public Gip $gip;

    public Hkd $hkd;

    public Huf $huf;

    public Jpy $jpy;

    public Mxn $mxn;

    public Myr $myr;

    public Nok $nok;

    public Nzd $nzd;

    public Pln $pln;

    public Ron $ron;

    public Sek $sek;

    public Sgd $sgd;

    public Usd $usd;
}
