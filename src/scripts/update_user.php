<?php
/**
 * src/scripts/update_user.php
 *
 * Usage:
 *  php src/scripts/update_user.php <id> username <username> email <email> password <password> [--json]
 *
 * Examples:
 *  php src/scripts/update_user.php 1 username pablo
 *  php src/scripts/update_user.php 1 username pablo email 123@gmail.com
 *  php src/scripts/update_user.php 1 username pablo --json
 */

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Utility\Utils;

// 1) load .env
Utils::loadEnv(dirname(__DIR__, 2));

// 2) validate CLI args
$fich = basename(__FILE__);
//Validate min/max args
if ($argc < 4 || $argc > 9) {
    echo <<<USAGE
Usage: php $fich <id> username <username> email <email> password <password> [--json]
USAGE;
    exit(1);
}

//Check json param
$hasJson = in_array('--json', $argv, true);

//Count update parameters
$paramCount = $argc - 2 - ($hasJson ? 1 : 0);

//Must be pair (key/value)
if ($paramCount % 2 !== 0) {
    Utils::printMessage(['Message' => "Los parámetros deben venir en pares key value."], $hasJson);
    exit(1);
}

$id = (int)$argv[1];

// 4) get entity manager
$entityManager = DoctrineConnector::getEntityManager();

// 5) Check uniqueness constraints (username/email)
$userRepository = $entityManager->getRepository(User::class);

/** check if user already existing or not */
$existing = $userRepository->find($id);
if (!$existing instanceof User) {
    Utils::printMessage(['message' => "Usuario con id '$id' no existe."], $hasJson);
    exit(1);
}
$errors = [];
/**update user thought the input and check the validation of the input data**/
for($i=1; $i < $argc/2; $i++){
    switch($argv[$i*2]){
        case "username":
            $username = trim($argv[$i*2+1]);
            $UserSameName = $userRepository->findOneBy(['username' => $username]);
            if ($UserSameName instanceof User){
                $errors[] = "Username '$username' already exists.";
            }else{
                $existing -> setUsername($username);
            }
            break;

        case "email":
            $email = trim($argv[$i*2+1]);
            $userSameEmail = $userRepository->findOneBy(['email' => $email]);
            //validar el formato de email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email is not valid.';
            }
            //validar para que no coincide con otro gmail
            else if ($userSameEmail instanceof User) {
                $errors[] = "Email '$email' already exists.";
            }else{
                $existing -> setEmail($email);
            }

            break;

        case "password":
            $existing -> setPassword($argv[$i*2+1]);
            break;
        default:
            break;
    }
}

/**check update username already exist**/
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


$entityManager->flush();
if ($hasJson) {
    echo json_encode($existing, JSON_PRETTY_PRINT);
} else {
    echo <<<OUT
        Usuario existe:
          id: $id
          username: {$existing->getUsername()}
          email: {$existing->getEmail()}
        OUT;
}


