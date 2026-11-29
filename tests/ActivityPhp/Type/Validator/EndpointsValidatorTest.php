<?php declare(strict_types=1);

namespace ActivityPhpTest\Type\Validator;

use ActivityPhp\Type;
use ActivityPhp\Type\Core\Activity;
use ActivityPhp\Type\Extended\Actor\Person;
use ActivityPhp\Type\Validator\EndpointsValidator;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(EndpointsValidator::class)]
class EndpointsValidatorTest extends TestCase
{
    public static function dataValid(): array
    {
        return [
            ['endpoints', Person::class, 'http://sally.example.org/endpoints.json'],
            # Set endpoints as a string
            [
                'endpoints',
                Person::class,
                [
                    'proxyUrl'                   => 'http://example.org/proxy.json',
                    'oauthAuthorizationEndpoint' => 'http://example.org/oauth.json',
                    'oauthTokenEndpoint'         => 'http://example.org/oauth/token.json',
                    'provideClientKey'           => 'http://example.org/provide-client-key.json',
                    'signClientKey'              => 'http://example.org/sign-client-key.json',
                    'sharedInbox'                => 'http://example.org/shared-inbox.json',
                ],
            ],
        ];
    }

    public static function dataExceptions()
    {
        return [
            ['endpoints', Person::class, 'htt://sally.example.org/endpoints.json'],
            # Set endpoints as a bad url
            ['endpoints', Person::class, 42],
            # Set endpoints with a bad type value
            ['endpoints', Activity::class, 'http://sally.example.org/endpoints.json'],
            # Set endpoints on a bad type
            [
                'endpoints',
                Person::class,
                [
                    'proxyUrl'                   => 'http://example.org/proxy.json',
                    'oauthAuthorizationEndpoint' => 'http://example.org/oauth.json',
                    'oauthTokenEndpoint'         => 'http://example.org/oauth/token.json',
                    'provideClientKey'           => 'http://example.org/provide-client-key.json',
                    'signClientKey'              => 'htp://example.org/sign-client-key.json',
                    'sharedInbox'                => 'http://example.org/shared-inbox.json',
                ],
            ],
            # Set endpoints as a mapping with a malformed URL
            ['endpoints', Person::class, [['http://example.org/proxy.json']]],
        ];
        # Set endpoints as a mapping with a malformed key]
    }

    /**
     * Check that all core objects have a correct type property.
     * It checks that getter is working well too.
     *
     * @throws Exception
     */
    #[DataProvider('dataValid')]
    public function testValidAttributesScenarios($attr, $type, $value): void
    {
        $object          = new $type();
        $object->{$attr} = $value;

        // Cast $value
        if (is_array($value)) {
            if (isset($value['type'])) {
                $value = Type::create($value);
            } elseif (is_int(key($value))) {
                $value = array_map(
                    function ($value) {
                        return is_array($value) && isset($value['type'])
                            ? Type::create($value)
                            : $value;
                    },
                    $value,
                );
            } else {
                //$this->{$name} = $value;
            }
        }

        self::assertEquals($value, $object->{$attr});
    }

    #[DataProvider('dataExceptions')]
    public function testExceptionScenarios($attr, $type, $value): void
    {
        $this->expectException(Exception::class);

        $object          = new $type();
        $object->{$attr} = $value;
    }
}
