<?php

header('Content-Type: application/json');

require_once __DIR__ . '/autoload.php';

use app\data\Repository;

use app\business\Get;
use app\business\Add;
use app\business\Update;
use app\business\Delete;

use app\session\Session;

use app\validators\Validator;
use app\exceptions\DataException;
use app\exceptions\ValidationException;
use app\database\RepositoryDB;

// $repository = new Repository();
$validator = new Validator();


try {

    // $repository = new RepositoryDB();
    $repository = new Session();
    
    switch ($_SERVER['REQUEST_METHOD']) {
        case 'GET':
            $get = new Get($repository);
            echo json_encode($get->get());
            break;
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            $add = new Add($repository, $validator);
            $add->add($data);
            echo json_encode(['message' => 'POST request processed']);
            break;
        case 'PUT':
            $data = json_decode(file_get_contents('php://input'), true);
            $update = new Update($repository, $validator);
            $update->update($data);
            echo json_encode(['message' => 'PUT request processed']);
            break;
        case 'DELETE':
            $id = $_GET['id'];
            $delete = new Delete($repository);
            $delete->delete((int) $id);
            echo json_encode(['message' => 'DELETE request processed']);
            break;
        default:
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
    }
} catch (ValidationException $e) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Validation Exception',
        'message' => $e->getMessage()
    ]);
} catch (DataException $e) {
    http_response_code(404);
    echo json_encode([
        'error' => 'Data Exception',
        'message' => $e->getMessage()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['Error con la base de datos' => $e->getMessage()]);
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal Server Error',
        'message' => $e->getMessage()
    ]);
} catch (TypeError $e) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Type Error',
        'message' => $e->getMessage()
    ]);
}
