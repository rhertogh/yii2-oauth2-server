<?php

namespace rhertogh\Yii2Oauth2Server\models;

use DateTimeImmutable;
use Lcobucci\JWT\Builder;
use League\OAuth2\Server\Entities\ClientEntityInterface;
use League\OAuth2\Server\Entities\Traits\AccessTokenTrait;
use rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2AccessTokenInterface;
use rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2AccessTokenScopeInterface;
use rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2ScopeInterface;
use rhertogh\Yii2Oauth2Server\models\behaviors\DateTimeBehavior;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2ClientRelationTrait;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2EntityIdentifierTrait;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2ExpiryDateTimeTrait;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2ScopesRelationTrait;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2TokenTrait;
use rhertogh\Yii2Oauth2Server\models\traits\Oauth2UserIdentifierTrait;
use yii\helpers\ArrayHelper;

/**
 * @property DateTimeImmutable $expiry_date_time
 * @property Oauth2Client $clientRelation
 * @property Oauth2ScopeInterface[] $scopesRelation
 */
class Oauth2AccessToken extends base\Oauth2AccessToken implements Oauth2AccessTokenInterface
{
    use Oauth2EntityIdentifierTrait;
    use AccessTokenTrait;
    use Oauth2TokenTrait;
    use Oauth2ExpiryDateTimeTrait;
    use Oauth2UserIdentifierTrait;
    use Oauth2ScopesRelationTrait;
    use Oauth2ClientRelationTrait {
        __set as clientRelationSetter;
        setClient as clientSetter;
    }

    public const TYPE_BEARER = 1;
    public const TYPE_MAC = 2;

    /////////////////////////////
    /// ActiveRecord Settings ///
    /////////////////////////////

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'dateTimeBehavior' => DateTimeBehavior::class
        ]);
    }

    /////////////////////////
    /// Getters & Setters ///
    /////////////////////////

    /**
     * @inheritDoc
     */
    public function setClient(ClientEntityInterface $client): void
    {
        $this->clientSetter($client);
        $this->type = Oauth2AccessToken::TYPE_BEARER; // Fixed for now.
    }

    /**
     * Explicitly overrides the generated ActiveRecord relation getter so the
     * OAuth entity getter remains authoritative across supported PHP versions.
     */
    public function getClient(): ClientEntityInterface
    {
        return $this->clientRelation;
    }

    /**
     * Explicitly overrides the generated ActiveRecord relation getter for the
     * OAuth entity's scope collection across supported PHP versions.
     *
     * @return Oauth2ScopeInterface[]
     */
    public function getScopes(): array
    {
        return $this->scopesRelation;
    }

    /**
     * @inheritDoc
     */
    public function __set($name, $value)
    {
        // wrapper function to ensure the __set function of the Oauth2ClientRelationTrait is never overwritten.
        $this->clientRelationSetter($name, $value);
    }

    /**
     * @inheritDoc
     */
    public function getScopesRelationClassName()
    {
        return Oauth2AccessTokenScopeInterface::class;
    }

    public function __toString(): string
    {
        return $this->toString();
    }

    /**
     * @return \Lcobucci\JWT\Token\Plain
     * @see https://github.com/thephpleague/oauth2-server/issues/885
     */
    private function convertToJWT()
    {
        $this->initJwtConfiguration();
        $builder = $this->jwtConfiguration->builder();
        return $this->buildJwt($builder)->getToken(
            $this->jwtConfiguration->signer(),
            $this->jwtConfiguration->signingKey()
        );
    }

    protected function buildJwt(Builder $builder)
    {
        // Default claims added by `\League\OAuth2\Server\Entities\Traits\AccessTokenTrait::convertToJWT`.
        return $builder
            ->permittedFor($this->getClient()->getIdentifier())
            ->identifiedBy($this->getIdentifier())
            ->issuedAt(new DateTimeImmutable())
            ->canOnlyBeUsedAfter(new DateTimeImmutable())
            ->expiresAt($this->getExpiryDateTime())
            ->relatedTo($this->getSubjectIdentifier())
            ->withClaim('scopes', $this->getScopes())
            ->withClaim(static::TOKEN_CLAIM_CLIENT_ID, $this->getClient()->getIdentifier());
    }
}
