<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWisepad3\Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWiseposE\Option1 as Option12;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Cellular\Option1 as Option13;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Offline\Option1 as Option14;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\RebootWindow\Option1 as Option15;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS700\Option1 as Option16;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS710\Option1 as Option17;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping\Option1 as Option18;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneM425\Option1 as Option19;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP400\Option1 as Option110;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP630\Option1 as Option111;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneUx700\Option1 as Option112;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneV660p\Option1 as Option113;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\Option1 as Option114;

final class Post extends DTO
{
    public string|Option1 $bbpos_wisepad3;

    public string|Option12 $bbpos_wisepos_e;

    public string|Option13 $cellular;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $name;

    public string|Option14 $offline;

    public string|Option15 $reboot_window;

    public string|Option16 $stripe_s700;

    public string|Option17 $stripe_s710;

    public string|Option18 $tipping;

    public string|Option19 $verifone_m425;

    public string|Option110 $verifone_p400;

    public string|Option111 $verifone_p630;

    public string|Option112 $verifone_ux700;

    public string|Option113 $verifone_v660p;

    public string|Option114 $wifi;
}
