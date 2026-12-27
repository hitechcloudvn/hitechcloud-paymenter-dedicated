<?php

declare(strict_types=1);

namespace Paymenter\Extensions\Servers\HiTechCloudDedicated;

use App\Attributes\ExtensionMeta;
use HiTechCloud\Paymenter\BaseServer;

// Release zips bundle the libraries in lib/; a Composer install autoloads them instead.
if (is_file(__DIR__ . '/lib/autoload.php')) {
    require_once __DIR__ . '/lib/autoload.php';
}

#[ExtensionMeta(
    name: 'HiTechCloud Dedicated Server & Colocation',
    description: 'Resell HiTechCloud Dedicated Server & Colocation from my.hitechcloud.vn through the HiTechCloud User API',
    version: '0.1.0',
    author: 'HiTechCloud',
    url: 'https://github.com/hitechcloudvn/hitechcloud-paymenter-dedicated',
)]
class HiTechCloudDedicated extends BaseServer
{
    public const GROUP = 'dedicated';
}
