<?php 
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: *');
header('Access-Control-Allow-Methods: *');
header('Access-Control-Allow-Credentials: true');

header('Content-type: application/json');
require_once "functions.php";

$method = $_SERVER['REQUEST_METHOD'];
$q = $_GET['q'];
$params = explode('/', $q);

if ($params[0] === 'core') {
    array_shift($params);
}

$type = $params[0];
$id = isset($params[1]) ? $params[1] : null;
$path = isset($params[1]) ? array_slice($params, 1) : null;
$path = isset($path) ? implode('/', $path) : null;

if ($method === "GET"){
    if ($type === 'disk'){
        echo json_encode(getInfo());
    }
    elseif ($type === 'files'){
        $arrQuery = [
            'path' => '/',
            'fields' => '_embedded.items.name,_embedded.items.type',
            'limit' => 100,
            'offset' => 0,
            'preview_crop' => '',
            'preview_size' => '',
            'sort' => ''
        ];
        echo json_encode(resources($arrQuery, 'standart'));
    }
    elseif ($type === 'trash'){
        $arrQuery = [
            'path' => '/',
            'fields' => '_embedded.items.name,_embedded.items.type',
            'limit' => 100,
            'offset' => 0,
            'preview_crop' => '',
            'preview_size' => '',
            'sort' => ''
        ];
        echo json_encode(resources($arrQuery, 'trash'));
    }
    elseif ($type === 'directory'){
        $arrQuery = [
            'path' => "/$path",
            'fields' => '_embedded.items.name,_embedded.items.type',
            'limit' => 100,
            'offset' => 0,
            'preview_crop' => '',
            'preview_size' => '',
            'sort' => ''
        ];
        echo json_encode(resources($arrQuery, 'directory'));
    }
}
elseif ($method === "POST"){
    if ($type === 'upload_file') {
        if (isset($_FILES['file'])) {
            $file = $_FILES['file'];
            
            $result = resourcesUpload($file['tmp_name'], '/upload/' . $file['name']);
            echo json_encode($result);
        }
    }
}
elseif ($method === "PUT"){
    if ($type === 'create_dir'){
        if($id){ 
            $data = file_get_contents('php://input');
            $data = json_decode($data, true);
            $arrQuery = [
                'path' => "/$path",
                'fields' => '_embedded.items.name,_embedded.items.type',
            ];

            echo json_encode(resourcesCreateDir($arrQuery));
        }
    }
}
elseif ($method === "DELETE"){
    if ($type === 'directory'){
        if($path){
            $arrQuery = [
                'path' => "/$path",
                'permanently' => false,
                'fields' => 'name,_embedded.items.path',
            ];
            echo json_encode(resourcesDelete($arrQuery));
        }
    }
}
