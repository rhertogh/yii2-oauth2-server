<?php

namespace Yii2Oauth2ServerTests\unit\components\server;

use Codeception\Test\Unit;
use League\OAuth2\Server\CryptKeyInterface;
use League\OAuth2\Server\Repositories\AccessTokenRepositoryInterface;
use rhertogh\Yii2Oauth2Server\components\server\Oauth2ResourceServer;

class Oauth2ResourceServerTest extends Unit
{
    public function testResourceServerConstructorMatchesLeagueOAuthServerContract(): void
    {
        $repository = $this->createMock(AccessTokenRepositoryInterface::class);
        $publicKey = $this->createMock(CryptKeyInterface::class);

        $server = new Oauth2ResourceServer($repository, $publicKey);

        $this->assertInstanceOf(Oauth2ResourceServer::class, $server);
    }
}
