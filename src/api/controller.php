<?php
declare(strict_types=1);

function handleRequest(string $method, string $resource, ?string $id, ?array $input = null) 
: array {
    if ($resource !== "items") {
        http_response_code(404);
        return ["error" => "Ressource not found"];
    }

    $file = __DIR__ . '/../data.json';
    $data = json_decode(file_get_contents($file), true) ?? [];


    return match ($method) {
        'GET' => getData($data, $id),
        'POST' => addData($data, $input),
        'DELETE' => deleteData($data, $id),
        'PUT' => changeData($data, $id, $input),
        default  => methodNotAllowed(),
    };
}

function getData(Array $data, ?string $id): array
{
    if ($id === null) 
    {
        return $data;
    }
    $item = $data[$id] ?? null;
    
    if ($item === null) {
        http_response_code(404);
        return ['error' => 'Item not found'];
    }
    return $item;
}

function addData(Array $data, ?array $input): array
{
    $input ??= json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        http_response_code(400);
        return ["error" => "Invalid JSON"];
    }
    $id = count($data)+1;
    $data[$id] = $input;

    $file = __DIR__ . '/../data.json';
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    
    http_response_code(201);
    
    return ($id === count($data)) ?["statusCode" => http_response_code(201), "message" => "has not been added", "id" => $id] : ["statusCode" => http_response_code(203), "message" => "has beed seccesfully added"];       return(["statusCode" => http_response_code(203), "message" => "has beed seccesfully added"]);
}

function deleteData(Array $data, string $id): array
{
    if ($id === null || !isset($data[$id])) {
        http_response_code(404);
        return ["error" => "Item not found"];
    }
    
    $file = __DIR__ . '/../data.json';
    unset($data[$id]);

    file_put_contents(
        $file,
        json_encode($data, JSON_PRETTY_PRINT)
    );

    return [
        "message" => "Item $id deleted successfully"
    ];

}

function changeData(array $data, string $id, Array $input): array
{
     if ($id === null) {
        http_response_code(404);
        return ["error" => "Item not found"];
    } else {
        $input ??= json_decode(file_get_contents('php://input'), true);

        if (!is_array($input)) {
            http_response_code(400);
            return ["error" => "Invalid JSON"];
        }
        
        $current = $data[$id];

        $data[$id] = [
        'name' => $input['name'] ?? $current['name'] ?? null,
        'date' => $input['date'] ?? $current['date'] ?? null,
        'role' => $input['role'] ?? $current['role'] ?? null,
    ];
        file_put_contents(
            __DIR__ . '/../data.json',
            json_encode($data, JSON_PRETTY_PRINT)
        );
    }

    return [
        "message" => "Item $id has been successfully updated"
    ];

}

function methodNotAllowed(): array
{
    http_response_code(405);
    return ['error' => 'Method not allowed'];
}