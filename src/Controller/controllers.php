<?php

/**
 * ResultsDoctrine - controllers.php
 *
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.etsisi.upm.es/ ETS de Ingeniería de Sistemas Informáticos
 */

use MiW\Results\Entity\User;
use MiW\Results\Utility\DoctrineConnector;
use MiW\Results\Entity\Result;
use MiW\Results\Utility\utils;

function funcionHomePage(): void
{
    global $routes;
    //Ruta Vía Web Usuario
    $rutaListado = $routes->get('ruta_user_list')->getPath();
    $rutaMostrarUser =$routes->get('ruta_user_show')->getPath();
    $rutasEliminarUser = $routes->get('ruta_user_delete')->getPath();
    $rutaCrearUser = $routes->get('ruta_user_add')->getPath();
    $rutaActualizarUser = $routes->get('ruta_user_update')->getPath();

    //Ruta Vía Web Resultado
    $resultadoListado = $routes->get('ruta_result_list')->getPath();
    $rutaMostrarResultado = $routes->get('ruta_result_show')->getPath();
    $rutaEliminarResultado = $routes->get('ruta_result_delete')->getPath();
    $rutaCrearResultado = $routes->get('ruta_resultado_add')->getPath();
    $rutaActualizarResultado = $routes->get('ruta_result_update')->getPath();

    echo <<< MARCA_FIN
    <h2> Usuario </h2> 
    
    <ul>
        <li><a href="$rutaListado">Listado Usuarios</a></li>
    </ul>
    
    <p><br>Obtener Usuario con id: <br>
        &nbsp;&nbsp;Normal: $rutaMostrarUser <br>
        &nbsp;&nbsp;Json: $rutaMostrarUser?Json</p>

    <p><br>Eliminar Usuario con id: <br>
    &nbsp;&nbsp;Normal: $rutasEliminarUser <br>
    &nbsp;&nbsp;Json: $rutasEliminarUser?Json</p>

    <p><br>Crear Usuario con parametro: <br>
    &nbsp;&nbsp;Normal: $rutaCrearUser?username={username}&email={email}&password={password} <br>
    &nbsp;&nbsp;Json: $rutaCrearUser?username={username}&email={email}&password={password}&json<br>
    &nbsp;&nbsp;Ejemplo: $rutaCrearUser?username=test&email=test@123.com&password=123 </p>

    <p><br>Actualizar Usuario con id, parametros: <br>
    &nbsp;&nbsp;Normal: $rutaActualizarUser?username={username}&email={email}&password={password} <br>
    &nbsp;&nbsp;Json: $rutaActualizarUser?username={username}&email={email}&password={password}&json<br>
    &nbsp;&nbsp;Ejemplo: $rutaActualizarUser?username=test</p>

    <h2> Resultado </h2> 
    <ul>
        <li><a href="$resultadoListado">Listado Usuarios</a></li>
    </ul>
    
        <p><br>Obtener Resultado con id: <br>
        &nbsp;&nbsp;Normal: $rutaMostrarResultado <br>
        &nbsp;&nbsp;Json: $rutaMostrarResultado?Json</p>
        
        <p><br>Eliminar Resultado con id: <br>
        &nbsp;&nbsp;Normal: $rutaEliminarResultado <br>
        &nbsp;&nbsp;Json: $rutaEliminarResultado?Json</p>
        
        <p><br>Crear Resultado con parametro: <br>
        &nbsp;&nbsp;Normal: $rutaCrearResultado?result={result}&userId={userId}&[time={time}]<br>
        &nbsp;&nbsp;Json: $rutaCrearResultado?result={result}&userId={userId}&[time={time}]&json</p>
        &nbsp;&nbsp;Ejemplo: $rutaCrearResultado?result=10&userId=5&json</p>
        
    <p><br>Actualizar Usuario con id, parametros: <br>
    &nbsp;&nbsp;Normal: $rutaActualizarResultado?result={newResult} <br>
    &nbsp;&nbsp;Json: $rutaActualizarResultado?result={newResult}&json<br>
    &nbsp;&nbsp;Ejemplo: $rutaActualizarResultado?result=7</p>
    
    MARCA_FIN;
}

function funcionListadoUsuarios(): void
{
    $entityManager = DoctrineConnector::getEntityManager();

    $userRepository = $entityManager->getRepository(User::class);
    $users = $userRepository->findAll();
    var_dump($users);
}

function funcionMostrarUsuario(string $id): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $userRepository = $entityManager->getRepository(User::class);

    $id=(int)$id;
    $user = $userRepository->find($id);
    if (!$user instanceof User) {
        Utils::printMessage(['message' => "No encuentra Usuario con id '$id'."], isset($_GET['json']));
        return;
    }

    // 4) Si el usuario existe → mostrarlo
    if (isset($_GET['json'])) {
        // Salida en JSON
        echo json_encode($user, JSON_PRETTY_PRINT);
        return;
    }

    // 5) Salida HTML (version normal)
    var_dump($user);

}

function funcionEliminarUsuario(string $id): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $userRepository = $entityManager->getRepository(User::class);

    $id=(int)$id;
    $user = $userRepository->find($id);
    $hasJson = isset($_GET['json']);
    if (!$user instanceof User) {
        Utils::printMessage(['message' => "No encuentra Usuario con id '$id'."], $hasJson);
        return;
    }

    $entityManager->remove($user);
    $entityManager->flush();

    Utils::printMessage(['message' => "Usuario con id $id eliminado."], $hasJson);
}

function funcionCrearUsuario(): void{
    $entityManager = DoctrineConnector::getEntityManager();
    $userRepository = $entityManager->getRepository(User::class);

    $username = $_GET['username'] ?? null;
    $email =  $_GET['email'] ?? null;
    $password = $_GET['password'] ?? null;
    $hasJson = isset($_GET['json']);

    if(!($username && $email & $password)){
        Utils::printMessage(['message' => "Falta parámetro sin introducir"], $hasJson);
        return;
    }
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
        return;
    }

    try {
        $user = new User($username, $email, $password, true, false);
        $entityManager->persist($user);
        $entityManager->flush();

        if ($hasJson) {
            echo json_encode($user, JSON_PRETTY_PRINT);
        } else {
            echo "<pre>";
            echo <<<OUT
        User added: 
            ID: {$user->getId()}
            username: {$user->getUsername()}
            email: {$user->getEmail()}
        OUT;
        echo "</pre>";
        }
    } catch (Throwable $e) {
        Utils::printMessage(['Error' => $e->getMessage()], $hasJson);
        return;
    }

}

function funcionActualizarUsuario (string $id):void{
    $entityManager = DoctrineConnector::getEntityManager();
    $userRepository = $entityManager->getRepository(User::class);

    $id = (int)$id;
    $hasJson = isset($_GET['json']);

    // Buscar usuario existente
    $user = $userRepository->find($id);
    if (!$user instanceof User) {
        Utils::printMessage(['message' => "No se encuentra usuario con id '$id'"], $hasJson);
        return;
    }

    $fieldsMap = [
        'username' => 'setUsername',
        'email'    => 'setEmail',
        'password' => 'setPassword'
    ];

    $data = $_GET;
    unset($data['json']);

    if (empty($data)) {
        Utils::printMessage(['message' => "No hay datos para actualizar"], $hasJson);
        return;
    }

    $errors = [];

    foreach ($data as $field => $value) {

        if (!isset($fieldsMap[$field])) {
            continue;   // ignorar parámetros desconocidos
        }

        $value = trim($value);
        if ($value === '') {
            $errors[] = "El campo '$field' no puede estar vacío.";
            continue;
        }

        // Validación email
        if ($field === 'email') {

            // formato válido
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Email '$value' no válido.";
                continue;
            }

            // email único (excepto si es el mismo usuario)
            $userSameEmail = $userRepository->findOneBy(['email' => $value]);
            if ($userSameEmail instanceof User && $userSameEmail->getId() !== $user->getId()) {
                $errors[] = "Email '$value' ya existe.";
                continue;
            }
        }

        // Validación username único
        if ($field === 'username') {
            $exists = $userRepository->findOneBy(['username' => $value]);
            if ($exists instanceof User && $exists->getId() !== $user->getId()) {
                $errors[] = "El username '$value' ya existe.";
                continue;
            }
        }

        // Aplicar setter dinámico
        $setter = $fieldsMap[$field];
        $user->$setter($value);
    }

    // Si hay errores → mostrar y cancelar
    if (!empty($errors)) {
        if ($hasJson) {
            echo json_encode(['errors' => $errors], JSON_PRETTY_PRINT);
        } else {
            foreach ($errors as $err) {
                echo "Error: $err" . PHP_EOL;
            }
        }
        return;
    }

    // Guardar cambios
    $entityManager->flush();

    // Respuesta final
    if ($hasJson) {
        echo json_encode($user, JSON_PRETTY_PRINT);
    } else {
        echo "<pre>";
        echo <<<OUT
        Usuario actualizado correctamente:
          ID: {$user->getId()}
          Username: {$user->getUsername()}
          Email: {$user->getEmail()}
        OUT;
        echo "</pre>";
    }
}

function funcionListadoResultado(): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(Result::class);
    $results = $resultRepository -> findAll();
    var_dump($results);
}

function funcionMostrarResultado(string $id): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(Result::class);

    $id=(int)$id;
    $hasJson = isset($_GET['json']);
    $result = $resultRepository->find($id);
    if(!$result instanceof Result){
        Utils::printMessage(['message' => "No encuentra resultado con id '$id'."], $hasJson);
        return;
    }

    if ($hasJson) {
        echo json_encode($result, JSON_PRETTY_PRINT);
    } else {
        echo "<pre>";
        echo <<<OUT
        Resultado:
          username: {$result->getUser()->getUsername()}
          id: $id
          result: {$result->getResult()}
          time: {$result->getTime()->format('Y-m-d H:i:s')}
        OUT;
        echo "</pre>";
    }
}

function funcionEliminarResultado(string $id): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(Result::class);

    $id=(int)$id;
    $hasJson = isset($_GET['json']);
    $result = $resultRepository->find($id);

    if(!$result instanceof Result){
        Utils::printMessage(['message' => "No encuentra resultado con id '$id'."], $hasJson);
        return;
    }

    $entityManager->remove($result);
    $entityManager->flush();

    Utils::printMessage(['message' => "Resultado con id $id ha sido eliminado."], $hasJson);

}

function funcionCrearResultado(): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $UserRepository = $entityManager->getRepository(User::class);

    $result = (int)$_GET['result'];
    $userId=(int)$_GET['userId'];
    $timestamp = $_GET['time'] ?? new DateTime('now');
    $hasJson = isset($_GET['json']);

    $user = $UserRepository -> find($userId);
    if(!$user  instanceof User){
        Utils::printMessage(['message' => "No encuentra Usuario con id '$userId'."], $hasJson);
        return;
    }

    $newResult = new Result($result, $user, $timestamp);
    try {
        $entityManager->persist($newResult);
        $entityManager->flush();

        if ($hasJson) {
            echo json_encode($newResult, JSON_PRETTY_PRINT);
        } else {
            echo "<pre>";
            echo <<<OUT
        Resultado:
          username: {$newResult->getUser()->getUsername()}
          id: {$newResult->getId()}
          result: {$newResult->getResult()}
          time: {$newResult->getTime()->format('Y-m-d H:i:s')}
        OUT;
            echo "</pre>";
        }

    } catch (Throwable $exception) {
        echo $exception->getMessage();
    }

}

function funcionActualizarResultado(string $id): void
{
    $entityManager = DoctrineConnector::getEntityManager();
    $resultRepository = $entityManager->getRepository(Result::class);

    $id = (int)$id;
    $hasJson = isset($_GET['json']);

    // Buscar resultado existente
    $result = $resultRepository->find($id);
    if (!$result instanceof Result) {
        Utils::printMessage(['message' => "No se encuentra resultado con id '$id'"], $hasJson);
        return;
    }

    // Tomar el nuevo valor de result
    $newResult = $_GET['result'] ?? null;

    // Validación
    if ($newResult === null) {
        Utils::printMessage(['message' => "Debe proporcionar el parámetro 'result'"], $hasJson);
        return;
    }

    if (!ctype_digit($newResult)) {
        Utils::printMessage(['message' => "El parámetro 'result' debe ser un número entero"], $hasJson);
        return;
    }

    $result->setResult((int)$newResult);
    $entityManager->flush();

    // Respuesta
    if ($hasJson) {
        echo json_encode($result, JSON_PRETTY_PRINT);
    } else {
        echo "<pre>";
        echo <<<OUT
        Resultado actualizado correctamente:
          ID Result: {$result->getId()}
          Usuario:  {$result->getUser()->getUsername()}
          Nuevo valor: {$result->getResult()}
        OUT;
        echo "</pre>";
    }
}



