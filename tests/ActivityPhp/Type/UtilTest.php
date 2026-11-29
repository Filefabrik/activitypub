<?php

namespace ActivityPhpTest\Type;

use ActivityPhp\Exceptions\ArchitectureException;
use ActivityPhp\Type\Core\ObjectType;
use ActivityPhp\Type\Util;
use ActivityPhpTest\Helpers\InternalTestCase;
use Exception;
use PHPUnit\Framework\Attributes\CoversClass;
use stdClass;

#[CoversClass(Util::class)]
final class UtilTest extends InternalTestCase
{
    /**
     * Pass a non object as container
     */
    public function testIsTypeReturnFalse(): void
    {
        self::assertFalse(
            Util::isType('hello', 'type'),
        );
    }

    /**
     * Pass an object which is not a subclass
     * without strict mode.
     *
     * @throws \Exception
     */
    public function testIsNotASubclass(): void
    {
        $this->expectException(ArchitectureException::class);
        $obj = new stdClass();

        self::assertFalse(
            Util::subclassOf($obj, 'Class'),
        );
    }

    /**
     * Pass an object which is not a subclass
     * with strict mode.
     *
     * @throws \ActivityPhp\Exceptions\ArchitectureException
     */
    public function testIsStrictlyNotASubclass(): void
    {
        $this->expectException(Exception::class);

        $obj = new stdClass();

        self::assertFalse(
            Util::subclassOf($obj, 'Class', true),
        );
    }

    /**
     * Pass an malformed XML ISO 8601 duration
     * without strict mode.
     *
     * @throws \Exception
     */
    public function testIsNotAValidDuration(): void
    {
        self::assertFalse(
            Util::isDuration('MALFORMED'),
        );
    }

    /**
     * Test between() method.
     */
    public function testBetween(): void
    {
        // tests true
        self::assertTrue(Util::between(0, 0, 20));
        self::assertTrue(Util::between(10.5, 10, null));
        self::assertTrue(Util::between(10, null, 10));
        self::assertTrue(Util::between(15, 15, null));
        self::assertTrue(Util::between(-9.6, -10, 10));

        // tests false
        self::assertFalse(Util::between(0, 10, 20));
        self::assertFalse(Util::between(0, 10, null));
        self::assertFalse(Util::between(15, null, 10));
        self::assertFalse(Util::between(15, null, null));
        self::assertFalse(Util::between('Hello', -10, 10));
    }

    /**
     * Pass an illegal type for validateBcp47 string
     */
    public function testIsNotAValidBcp47Type(): void
    {
        self::assertFalse(
            Util::validateBcp47([]),
        );
    }

    /**
     * Pass an illegal type for validateCollection
     *
     * @throws \Exception
     */
    public function testValidateCollectionNotAnObject(): void
    {
        self::assertFalse(
            Util::validateCollection('MyStringCollection'),
        );
    }

    /**
     * Pass an illegal type for validateCollectionPage
     */
    public function testValidateCollectionPageInvalidObject(): void
    {
        $this->expectException(Exception::class);

        Util::validateCollectionPage(new ObjectType());
    }

    /**
     * Pass a malformed JSON string
     */
    public function testDecodeJsonFailing(): void
    {
        $this->expectException(Exception::class);

        Util::decodeJson('hello');
    }

    /**
     * Pass JSON string and get an array
     *
     * @throws \Exception
     */
    public function testDecodeJson(): void
    {
        self::assertEquals(
            ['name' => 'hello'],
            Util::decodeJson('{"name":"hello"}'),
        );
    }

    /**
     * An object must have a property.
     * In non-strict mode, it must return false
     *
     * @throws \Exception
     */
    public function testHasPropertiesFailingNonStrictMode(): void
    {
        $item = new stdClass();

        self::assertFalse(
            Util::hasProperties($item, ['type']),
        );
    }

    /**
     * Pass a malformed magnet string
     */
    public function testValidateMagnetFailing(): void
    {
        self::assertFalse(
            Util::validateMagnet('magnet:?xx=false'),
        );
    }

    /**
     * Pass a valid magnet link
     */
    public function testValidateMagnet(): void
    {
        self::assertTrue(
            Util::validateMagnet(
                'magnet:?xs=https%3A%2F%2Fexample.com%2Fstatic%2Ftorrents%2F3a1234-azerty.torrent&xt=urn:btih:e12f01fb316895&dn=A+dname%5D&tr=wss%3A%2F%2Fexample.com%3A443%2Ftracker%2Fsocket&tr=https%3A%2F%2Fexample.com%2Ftracker%2Fannounce&ws=https%3A%2F%2Fexample.com%2Fstatic%2Fwebseed%2F3af1234-azerty.mp4',
            ),
        );
    }

    /**
     * Pass a valid media type
     */
    public function testValidateMediaType(): void
    {
        self::assertTrue(Util::validateMediaType('application/json'));
    }

    /**
     * Pass a valid multiple media type
     */
    public function testValidateMultiMediaType(): void
    {
        self::assertTrue(Util::validateMediaType('application/x-bittorrent;x-scheme-handler/magnet'));
    }
}
