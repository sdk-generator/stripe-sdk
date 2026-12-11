<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * The status of the app install.
 *
 * Used by:
 * - apps.install.Status
 * - V1.Apps.Installs.Get.Query.Status
 */
enum AppsInstallEnum: string
{
    case InstallFailed = 'install_failed';
    case Installed = 'installed';
    case Installing = 'installing';
    case UninstallFailed = 'uninstall_failed';
    case Uninstalling = 'uninstalling';
}
