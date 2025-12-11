<?php
/**
 * src/scripts/get_result.php
 *
 * Usage:
 *  php src/scripts/get_result.php <id> [--json]
 *
 * Examples:
 *  php src/scripts/get_user.php 1
 *  php src/scripts/get_user.php 1 --json
 */

require  dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\Result;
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
$resultRepository = $entityManager->getRepository(Result::class);

/** check id */
$result = $resultRepository->find($id);
if(!$result instanceof Result){
    Utils::printMessage(['message' => "No se encuentra el resultado con id '$id'"], $hasJson);
    exit(1);
}else{
    if ($hasJson) {
        echo json_encode($result, JSON_PRETTY_PRINT);
    } else {
        echo <<<OUT
        Resultado:
          username: {$result->getUser()->getUsername()}
          id: $id
          result: {$result->getResult()}
          time: {$result->getTime()->format('Y-m-d H:i:s')}
        OUT;
    }
}