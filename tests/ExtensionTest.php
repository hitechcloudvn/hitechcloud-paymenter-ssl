<?php

declare(strict_types=1);

namespace HiTechCloud\Paymenter\Extension\Tests;

use HiTechCloud\Paymenter\Testing\ServerTestCase;
use Paymenter\Extensions\Servers\HiTechCloudSsl\HiTechCloudSsl;

final class ExtensionTest extends ServerTestCase
{
    protected function extensionClass(): string
    {
        return HiTechCloudSsl::class;
    }

    public function testMetadata(): void
    {
        $attr = (new \ReflectionClass(HiTechCloudSsl::class))->getAttributes(\App\Attributes\ExtensionMeta::class)[0]->newInstance();
        self::assertSame('HiTechCloud SSL Certificates', $attr->name);
        self::assertSame('ssl', HiTechCloudSsl::GROUP);
    }
}
