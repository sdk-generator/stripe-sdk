<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWisepad3\Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\BbposWiseposE\Option1 as BbposWiseposEOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Cellular\Option1 as CellularOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Offline\Option1 as OfflineOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\RebootWindow\Option1 as RebootWindowOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS700\Option1 as StripeS700Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\StripeS710\Option1 as StripeS710Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Tipping\Option1 as TippingOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneM425\Option1 as VerifoneM425Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP400\Option1 as VerifoneP400Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneP630\Option1 as VerifoneP630Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneUx700\Option1 as VerifoneUx700Option1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\VerifoneV660p\Option1 as VerifoneV660pOption1;
use \StripeSDK\DTOs\V1\Terminal\Configurations\ByConfiguration\Post\Wifi\Option1 as WifiOption1;

final class Post extends DTO
{
    public string|Option1 $bbpos_wisepad3;

    public string|BbposWiseposEOption1 $bbpos_wisepos_e;

    public string|CellularOption1 $cellular;

    public StringMap $expand;

    #[Length(max: 100)]
    public string $name;

    public string|OfflineOption1 $offline;

    public string|RebootWindowOption1 $reboot_window;

    public string|StripeS700Option1 $stripe_s700;

    public string|StripeS710Option1 $stripe_s710;

    public string|TippingOption1 $tipping;

    public string|VerifoneM425Option1 $verifone_m425;

    public string|VerifoneP400Option1 $verifone_p400;

    public string|VerifoneP630Option1 $verifone_p630;

    public string|VerifoneUx700Option1 $verifone_ux700;

    public string|VerifoneV660pOption1 $verifone_v660p;

    public string|WifiOption1 $wifi;
}
