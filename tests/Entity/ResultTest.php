<?php

/**
 * tests/Entity/ResultTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Entity;

use PHPUnit\Framework\Attributes\{ CoversClass, Group };
use MiW\Results\Entity\{ Result, User };

/**
 * Class ResultTest
 *
 * @package MiW\Results\Tests\Entity
 */
#[Group("results")]
#[CoversClass(Result::class)]
class ResultTest extends \PHPUnit\Framework\TestCase
{
    private User $user;

    private Result $result;

    private const USERNAME = 'uSeR ñ¿?Ñ';
    private const POINTS = 2025;

    private \DateTime $time;

    /**
     * Sets up the fixture.
     * This method is called before a test is executed.
     *
     * @return void
     */
    protected function setUp(): void
    {
        $this->user = new User();
        $this->user->setUsername(self::USERNAME);
        $this->time = new \DateTime('now');
        $this->result = new Result(
            self::POINTS,
            $this->user,
            $this->time
        );
    }

    /**
     * Implement testConstructor
     *
     * @return void
     */
    public function testConstructor(): void
    {
        self::assertSame(self::POINTS, $this->result->getResult());
        self::assertSame($this->user, $this->result->getUser());
        self::assertSame($this->time, $this->result->getTime());
    }

    /**
     * Implement testGet_Id().
     *
     * @return void
     */
    public function testGetId():void
    {
        self::assertSame(0, $this->result->getId());
    }

    /**
     * Implement testUsername().
     *
     * @return void
     */
    public function testResult(): void
    {
        self::assertSame(self::POINTS, $this->result->getResult());

        // probar setter
        $this->result->setResult(999);
        self::assertSame(999, $this->result->getResult());
    }

    /**
     * Implement testUser().
     *
     * @return void
     */
    public function testUser(): void
    {
        self::assertSame($this->user, $this->result->getUser());
        self::assertSame(self::USERNAME, $this->result->getUser()->getUsername());
    }

    /**
     * Implement testTime().
     *
     * @return void
     */
    public function testTime(): void
    {
        self::assertSame($this->time, $this->result->getTime());

        // probar setter
        $newTime = new \DateTime('yesterday');
        $this->result->setTime($newTime);

        self::assertSame($newTime, $this->result->getTime());
    }

    /**
     * Implement testTo_String().
     *
     * @return void
     */
    public function testToString(): void
    {
        $str = $this->result->__toString();

        self::assertIsString($str);
        self::assertStringContainsString((string) self::POINTS, $str);
        self::assertStringContainsString(self::USERNAME, $str);
    }

    /**
     * Implement testJson_Serialize().
     *
     * @return void
     */
    public function testJsonSerialize(): void
    {
        $json = $this->result->jsonSerialize();

        self::assertIsArray($json);

        self::assertArrayHasKey('id', $json);
        self::assertArrayHasKey('result', $json);
        self::assertArrayHasKey('user', $json);
        self::assertArrayHasKey('time', $json);

        self::assertSame(self::POINTS, $json['result']);
    }
}
