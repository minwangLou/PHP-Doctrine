<?php
/**
 * src/scripts/delete_result.php
 *
 * Usage:
 *  php src/scripts/delete_result.php <idUser> <idResult> [--json]
 *
 * Examples:
 *  php src/scripts/delete_result.php 1 1
 *  php src/scripts/delete_result.php 2 2 --json
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;
use \MiW\Results\Entity\Result;
use \MiW\Results\Entity\User;

// load .env
Utils::loadEnv(dirname(__DIR__, 2));

// validate CLI args
$fich = basename(__FILE__);
if ($argc < 3 || $argc > 4) {
    echo <<<USAGE
Usage: php $fich <idUser> <idResult> [--json]
USAGE;
    exit(0);
}

$idUser = (int)$argv[1];
$idResult = (int)$argv[2];
$hasJson  = in_array('--json', $argv, true);

// get entity manager
$entityManager = DoctrineConnector::getEntityManager();

// get repository result and user
$resultRepository = $entityManager->getRepository(Result::class);
$userRepository = $entityManager->getRepository(User::class);

$user = $userRepository -> find($idUser);
if(!$user instanceof User){
    Utils::printMessage(['message' => "No encuentra el usuario id '$idUser' con dicho resultado"], $hasJson);
    exit(1);
}

$existingResultWithUserId = $resultRepository ->findOneBy(['id' => $idResult,
                                                        'user' => $user]);
if(!$existingResultWithUserId instanceof Result){
    Utils::printMessage(['message' => "No encuentra el resultado de id '$idResult'."], $hasJson);
    exit(1);
}

$entityManager ->remove($existingResultWithUserId);
$entityManager->flush();

Utils::printMessage(['message' => "resultado de id '$idResult' de id usuario '$idUser' ha sido eliminado"], $hasJson);



