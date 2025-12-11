<?php
/**
 * src/scripts/update_result.php
 *
 * Usage:
 *  php src/scripts/update_result.php <idUser> <idResult> <result> [--json]
 *
 * Examples:
 *  php src/scripts/update_result.php 1 2 10
 *  php src/scripts/update_result.php 2 2 8 json
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;
use MiW\Results\Entity\Result;

// load .env
Utils::loadEnv(dirname(__DIR__, 2));

// validate CLI args
$fich = basename(__FILE__);
if ($argc < 4 || $argc > 5) {
    echo <<<USAGE
Usage: php $fich <idUser> <idResult> <newResult> [--json]
USAGE;
    exit(0);
}
$hasJson  = in_array('--json', $argv, true);
$idUser = (int)$argv[1];
$idResult = (int)$argv[2];

if (!is_numeric($argv[3])) {
    $msg = "el valor del resultado debe ser un entero.";
    if ($hasJson) {
        echo json_encode(['message' => $msg], JSON_PRETTY_PRINT);
    } else {
        echo $msg . PHP_EOL;
    }
    exit(1);
}
$newResult = (int)$argv[3];


// get entity manager
$entityManager = DoctrineConnector::getEntityManager();

// get repository result and user
$resultRepository = $entityManager->getRepository(Result::class);
$userRepository = $entityManager->getRepository(User::class);

$user = $userRepository -> find($idUser);


if(!$user instanceof User){
    Utils::printMessage(['message' => "No se encuentra el usuario con id '$idUser'."], $hasJson);
    exit(1);
}

$resultFind = $resultRepository ->findOneBy(['id' => $idResult,
                                            'user' => $user]);
if(!$resultFind instanceof Result){
    Utils::printMessage(['message' => "No encuentra el resultado con id '$idResult'."], $hasJson);
    exit(1);
}

$resultFind -> setResult($newResult);
$entityManager->flush();


if ($hasJson) {
    echo json_encode($resultFind, JSON_PRETTY_PRINT);
} else {
    echo <<<OUT
Resultado actualizado:
  username: {$user -> getUsername()}
  idResult: $idResult
  resultado: $newResult
OUT;
}
