<?php

declare(strict_types=1);

namespace HiTechCloud\Paymenter\Extension\Tests;

use HiTechCloud\Paymenter\Testing\ServerTestCase;
use Paymenter\Extensions\Servers\HiTechCloudDedicated\HiTechCloudDedicated;

final class ExtensionTest extends ServerTestCase
{
    protected function extensionClass(): string
    {
        return HiTechCloudDedicated::class;
    }

    public function testMetadata(): void
    {
        $attr = (new \ReflectionClass(HiTechCloudDedicated::class))->getAttributes(\App\Attributes\ExtensionMeta::class)[0]->newInstance();
        self::assertSame('HiTechCloud Dedicated Server & Colocation', $attr->name);
        self::assertSame('dedicated', HiTechCloudDedicated::GROUP);
    }
}
