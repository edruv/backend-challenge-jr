<?php
    $base = "https://api.chucknorris.io/jokes";

    function sendJson($data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
    }

    function getJson($url) {
        $resp = @file_get_contents($url);

        if($resp === false) return null;
        return json_decode($resp, true);
    }

    $path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// --- GET /categories ---
    if ($path === "/categories") {
        $categories = getJson($base . "/categories");
        if (!$categories) {
            sendJson(["error" => "No se pudieron obtener las categorias"], 502);
        }
        sendJson($categories);
    }

// --- GET /joke/{category} ---
    if (preg_match("#^/joke/([^/]+)$#", $path, $matchs)) {
        $category = strtolower($matchs[1]);

        $categories = getJson($base . "/categories");
        if (!$categories || !in_array($category, array_map('strtolower', $categories))) {
            sendJson(["error" => "Categoria invalida"], 404);
        }

        $data = getJson($base . "/random?category=" . urlencode($category));
        if (!$data) {
            sendJson(["error" => "No se pudo obtener el chiste"], 502);
        }

        $result = [
            "id" => $data["id"] ?? null,
            "url" => $data["url"] ?? null,
            "category" => $category,
            "value" => $data["value"] ?? null
        ];

        sendJson($result);
    }

// --- path 404 ---
    sendJson(["error" => "Endpoint no encontrado"], 404);