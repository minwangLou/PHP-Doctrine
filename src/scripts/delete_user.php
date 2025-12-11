<?php
/**
 * src/scripts/delete_user.php
 *
 * Usage:
 *  php src/scripts/delete_user.php <id>[--json]
 *
 * Examples:
 *  php src/scripts/delete_user.php 1
 *  php src/scripts/add_user.php 1 --json
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;

// 1) load .env
Utils::loadEnv(dirname(__DIR__, 2));

// 2) validate CLI args
$fich = basename(__FILE__);
if ($argc < 2 || $argc > 3) {
    echo <<<USAGE

Usage: php $fich <id> [--json]

USAGE;
    exit(0);
}

$id = (int)$argv[1];
$hasJson  = in_array('--json', $argv, true);

// 4) get entity manager
$entityManager = DoctrineConnector::getEntityManager();

// 5) Check uniqueness constraints (username/email)
$userRepository = $entityManager->getRepository(User::class);

/** check id */
$existing = $userRepository->find($id);
if(!$existing instanceof User){
    Utils::printMessage(['message' => "No se encuentra el usuario con id: $id"], $hasJson);
    exit(1);

}else{// 6) Delete user
    $entityManager->remove($existing);
    $entityManager->flush();

    Utils::printMessage(['message' => "Usuario con id $id eliminado."], $hasJson);
}


