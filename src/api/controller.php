<?php

function handleRequest($method, $resource, $id, $input = null) {

    if ($resource !== "items") {
        http_response_code(404);
        return ["error" => "Ressource not found"];
    }

    $file = __DIR__ . '/../data.json';
    $data = json_decode(file_get_contents($file), true) ?? [];

    switch ($method) {
        case 'GET' :
            if ($id === null) {
                return $data;
            } else {
                $item = $data[$id] ?? null;
                if ($item) {
                    return $item;
                } else {
                    http_response_code(404);
                    return ["error" => "Item not found"];
                }
            }

        case 'POST' :
            
            if ($input === null) {
                $input = json_decode(file_get_contents("php://input"), true);
            }
            
            if (!is_array($input)) {
                http_response_code(400);
                return ["error" => "Invalid JSON"];
            }
            $id = uniqid();
            $data[$id] = $input;
            
            file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
            http_response_code(201);
            
            return ["id" => $id];

        case "DELETE":
            if ($id === null || !isset($data[$id])) {
                http_response_code(404);
                return ["error" => "Item not found"];
            }
            unset($data[$id]);
            file_put_contents(
                $file,
                json_encode($data, JSON_PRETTY_PRINT)
            );

            return [
                "message" => "Item $id deleted successfully"
            ];
        
        case "PUT":
            if ($id === null) {
                http_response_code(404);
                return ["error" => "Item not found"];
            } else {
                if ($input === null) {
                    $input = json_decode(file_get_contents("php://input"), true);
                }
    
                if (!is_array($input)) {
                    http_response_code(400);
                    return ["error" => "Invalid JSON"];
                }
                
                $data[$id]["name"] = $input["name"] !== $data[$id]["name"] ? $input["name"] : $data[$id]["name"];
                $data[$id]["date"] = $input["date"] !== $data[$id]["date"] ? $input["date"] : $data[$id]["date"];
                $data[$id]["role"] = $input["role"] !== $data[$id]["role"] ? $input["role"] : $data[$id]["role"];

                file_put_contents(
                    $file,
                    json_encode($data, JSON_PRETTY_PRINT)
                );
            }

            return [
                "message" => "Item $id has been successfully updated"
            ];

        default :

            http_response_code(405);
            return ["error" => "Method not allowed"]; 
    };
}