<?php

/**
 * tests/Entity/UserTest.php
 *
 * @category EntityTests
 * @package  MiW\Results\Tests
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

namespace MiW\Results\Tests\Entity;

use MiW\Results\Entity\User;
use PHPUnit\Framework\Attributes\{ CoversClass, Group };

/**
 * Class UserTest
 *
 * @package MiW\Results\Tests\Entity
 */
#[Group("users")]
#[CoversClass(User::class)]
class UserTest extends \PHPUnit\Framework\TestCase
{
    private User $user;

    /**
     * Sets up the fixture.
     * This method is called before a test is executed.
     */
    private const USERNAME = 'usuarioTest';
    private const EMAIL = 'test@example.com';
    private const PASSWORD = '12345';

    protected function setUp(): void
    {
        $this->user = new User();
    }

    public function testConstructor(): void
    {
        $user = new User(self::USERNAME, self::EMAIL, self::PASSWORD, true, true);

        self::assertSame(self::USERNAME, $user->getUsername());
        self::assertSame(self::EMAIL, $user->getEmail());
        self::assertTrue($user->isEnabled());
        self::assertTrue($user->isAdmin());
        self::assertNotEmpty($user->validatePassword(self::PASSWORD));
    }

    public function testGetId(): void
    {
        self::assertSame(0, $this->user->getId());
    }

    public function testGetSetUsername(): void
    {
        $this->user->setUsername(self::USERNAME);
        self::assertSame(self::USERNAME, $this->user->getUsername());
    }

    public function testGetSetEmail(): void
    {
        $this->user->setEmail(self::EMAIL);
        self::assertSame(self::EMAIL, $this->user->getEmail());
    }

    public function testIsSetEnabled(): void
    {
        $this->user->setEnabled(true);
        self::assertTrue($this->user->isEnabled());

        $this->user->setEnabled(false);
        self::assertFalse($this->user->isEnabled());
    }

    public function testIsSetAdmin(): void
    {
        $this->user->setIsAdmin(true);
        self::assertTrue($this->user->isAdmin());

        $this->user->setIsAdmin(false);
        self::assertFalse($this->user->isAdmin());
    }

    public function testSetValidatePassword(): void
    {
        $this->user->setPassword(self::PASSWORD);

        self::assertTrue(
            $this->user->validatePassword(self::PASSWORD),
            'Password should validate correctly'
        );

        self::assertFalse(
            $this->user->validatePassword('wrong'),
            'Wrong password should not validate'
        );
    }

    public function testToString(): void
    {
        $this->user->setUsername(self::USERNAME);
        $this->user->setEmail(self::EMAIL);

        $str = $this->user->__toString();

        self::assertIsString($str);
        self::assertStringContainsString(self::USERNAME, $str);
        self::assertStringContainsString(self::EMAIL, $str);
    }

    public function testJsonSerialize(): void
    {
        $this->user->setUsername(self::USERNAME);
        $this->user->setEmail(self::EMAIL);
        $this->user->setEnabled(true);
        $this->user->setIsAdmin(false);

        $json = $this->user->jsonSerialize();

        self::assertIsArray($json);

        self::assertArrayHasKey('id', $json);
        self::assertArrayHasKey('username', $json);
        self::assertArrayHasKey('email', $json);
        self::assertArrayHasKey('enabled', $json);
        self::assertArrayHasKey('admin', $json);

        self::assertSame(self::USERNAME, $json['username']);
        self::assertSame(self::EMAIL, $json['email']);
        self::assertTrue($json['enabled']);
        self::assertFalse($json['admin']);
    }
}
