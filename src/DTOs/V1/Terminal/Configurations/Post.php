<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post\{
    BbposWisepad3, BbposWiseposE, RebootWindow, StripeS700, StripeS710, VerifoneM425, VerifoneP400, VerifoneP630,
    VerifoneUx700, VerifoneV660p
};
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Cellular\Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Offline\Option1 as Option12;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Tipping\Option1 as Option13;
use \StripeSDK\DTOs\V1\Terminal\Configurations\Post\Wifi\Option1 as Option14;

final class Post extends DTO
{
    public BbposWisepad3 $bbpos_wisepad3;

    public BbposWiseposE $bbpos_wisepos_e;

    public string|Option1 $cellular;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $name;

    public string|Option12 $offline;

    public RebootWindow $reboot_window;

    public StripeS700 $stripe_s700;

    public StripeS710 $stripe_s710;

    public string|Option13 $tipping;

    public VerifoneM425 $verifone_m425;

    public VerifoneP400 $verifone_p400;

    public VerifoneP630 $verifone_p630;

    public VerifoneUx700 $verifone_ux700;

    public VerifoneV660p $verifone_v660p;

    public string|Option14 $wifi;
}
