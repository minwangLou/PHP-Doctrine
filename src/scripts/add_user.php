<?php
/**
 * src/scripts/add_user.php
 *
 * Usage:
 *  php src/scripts/add_user.php <username> <email> <password> [--json]
 *
 * Examples:
 *  php src/scripts/add_user.php juan juan@example.com secret123
 *  php src/scripts/add_user.php juan juan@example.com secret123 --json
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;

// 1) load .env
Utils::loadEnv(dirname(__DIR__, 2));

// 2) validate CLI args
$fich = basename(__FILE__);
if ($argc < 4 || $argc > 5) {
    echo <<<USAGE
Usage: php $fich <username> <email> <password> [--json]

USAGE;
    exit(0);
}

$username = trim($argv[1]);
$email    = trim($argv[2]);
$password = trim($argv[3]);
$hasJson  = in_array('--json', $argv, true);



// get entity manager
$entityManager = DoctrineConnector::getEntityManager();
// Check uniqueness constraints (username/email)
$userRepository = $entityManager->getRepository(User::class);

// validation
$errors = [];

/** check username */
$userSameName = $userRepository->findOneBy(['username' => $username]);
if ($userSameName instanceof User) {
    $errors[] = "Username '$username' already exists.";
}

/** check email */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email is not valid.';
}

$userSameEmail = $userRepository->findOneBy(['email' => $email]);
if ($userSameEmail instanceof User) {
    $errors[] = "Email '$email' already exists.";
}

if (!empty($errors)) {
    if ($hasJson) {
        echo json_encode(['errors' => $errors], JSON_PRETTY_PRINT);
    } else {
        foreach ($errors as $err) {
            echo "Error: $err" . PHP_EOL;
        }
    }
    exit(1);
}

// 6) create entity and persist
try {
    $user = new User($username, $email, $password, true, false);
    $entityManager->persist($user);
    $entityManager->flush();

    if ($hasJson) {
        echo json_encode(['id' => $user->getId(), 'user' => $user], JSON_PRETTY_PRINT);
    } else {
        echo <<<OUT
        Created User 
            ID: {$user->getId()}
            username: {$user->getUsername()}
            email: {$user->getEmail()}
        OUT;
    }
} catch (Throwable $e) {
    Utils::printMessage(['Error' => $e->getMessage()], $hasJson);
    exit(1);
}
