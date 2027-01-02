<?php

declare(strict_types=1);

namespace Mautic\ConfigBundle\Tests\Controller;

use Mautic\ConfigBundle\Model\SysinfoModel;
use Mautic\CoreBundle\Test\MauticMysqlTestCase;
use Symfony\Component\HttpFoundation\Request;

final class SysinfoControllerTest extends MauticMysqlTestCase
{
    public function testDbInfoIsShown(): void
    {
        $sysinfoModel = $this->getService(SysinfoModel::class);
        $dbInfo = $sysinfoModel->getDbInfo();

        // Request sysinfo page
        $crawler = $this->client->request(Request::METHOD_GET, '/s/sysinfo');
        self::assertResponseIsSuccessful();

        $databaseTable   = $crawler->filter('#dbinfo table');
        $dbVersion       = $databaseTable->filter('#dbinfo-version')->text();
        $dbDriver        = $databaseTable->filter('#dbinfo-driver')->text();
        $dbPlatform      = $databaseTable->filter('#dbinfo-platform')->text();
        $recommendations = $crawler->filter('#recommendations');

        $this->assertSame($dbInfo['version'], $dbVersion);
        $this->assertSame($dbInfo['driver'], $dbDriver);
        $this->assertSame($dbInfo['platform'], $dbPlatform);
        $this->assertGreaterThan(0, $recommendations->count());
    }
}
