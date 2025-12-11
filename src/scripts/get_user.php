<?php
/**
 * src/scripts/get_user.php
 *
 * Usage:
 *  php src/scripts/get_user.php <id> [--json]
 *
 * Examples:
 *  php src/scripts/get_user.php 1
 *  php src/scripts/get_user.php 1 --json
 */

require  dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;


// load .env
Utils::loadEnv(dirname(__DIR__, 2));

// validate CLI args
$fich = basename(__FILE__);
if ( $argc < 2 || $argc > 3) {
    echo <<<USAGE

Usage: php $fich <id> [--json]

USAGE;
    exit(0);
}

$id = (int)$argv[1];
$hasJson  = in_array('--json', $argv, true);

// get entity manager
$entityManager = DoctrineConnector::getEntityManager();

// Check uniqueness constraints (username/email)
$userRepository = $entityManager->getRepository(User::class);

/** check id */
$existing = $userRepository->find($id);
if(!$existing instanceof User){
    Utils::printMessage(['message' => "No se encuentra el usuario con $id"], $hasJson);
    exit(1);
}else{
    if ($hasJson) {
        echo json_encode($existing, JSON_PRETTY_PRINT);
    } else {
        echo <<<OUT
        Usuario:
          id: $id
          username: {$existing->getUsername()}
          email: {$existing->getEmail()}
        OUT;
    }
}
