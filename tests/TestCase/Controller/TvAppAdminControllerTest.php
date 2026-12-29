<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * The TV admin has no authentication, so every way to reach it must return 404.
 */
class TvAppAdminControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function disabledUrlProvider(): array
    {
        return [
            'index' => ['get', '/tv-app/1/admin'],
            'add form' => ['get', '/tv-app/1/admin/add'],
            'add submit' => ['post', '/tv-app/1/admin/add'],
            'fallback index' => ['get', '/tv-app-admin'],
            'fallback add form' => ['get', '/tv-app-admin/add/1'],
            'fallback add submit' => ['post', '/tv-app-admin/add/1'],
            'fallback toggle' => ['post', '/tv-app-admin/toggle/1'],
        ];
    }

    #[DataProvider('disabledUrlProvider')]
    public function testAdminIsDisabled(string $method, string $url): void
    {
        $this->enableCsrfToken();
        $this->{$method}($url);

        $this->assertResponseCode(404);
    }
}
