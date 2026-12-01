<?php

namespace rhertogh\Yii2Oauth2Server\models;

use DateTimeImmutable;
use rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2AuthCodeInterface;
use rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2AuthCodeScopeInterface;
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
 */
class Oauth2AuthCode extends base\Oauth2AuthCode implements Oauth2AuthCodeInterface
{
    use Oauth2EntityIdentifierTrait;
    use Oauth2UserIdentifierTrait;
    use Oauth2TokenTrait;
    use Oauth2ExpiryDateTimeTrait;
    use Oauth2ScopesRelationTrait;
    use Oauth2ClientRelationTrait {
        __set as clientRelationSetter;
    }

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
     * Explicitly overrides the generated ActiveRecord relation getter so the
     * OAuth entity getter remains authoritative across supported PHP versions.
     */
    public function getClient(): \League\OAuth2\Server\Entities\ClientEntityInterface
    {
        return $this->clientRelation;
    }

    /**
     * Explicitly overrides the generated ActiveRecord relation getter for the
     * OAuth entity's scope collection across supported PHP versions.
     *
     * @return \rhertogh\Yii2Oauth2Server\interfaces\models\Oauth2ScopeInterface[]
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
    public function getRedirectUri(): ?string
    {
        return $this->redirect_uri;
    }

    /**
     * @inheritDoc
     */
    public function setRedirectUri(string $uri): void
    {
        $this->redirect_uri = $uri;
    }

    /**
     * @inheritDoc
     */
    public function getScopesRelationClassName()
    {
        return Oauth2AuthCodeScopeInterface::class;
    }
}
