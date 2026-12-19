<?php

declare(strict_types=1);

namespace PayFlow\Tests;

use PHPUnit\Framework\TestCase;

require "./src/api/controller.php";

final class ApiRestTest extends TestCase
{
    private string $dataFile;
    private string $backup;

    protected function setUp(): void
    {
        $this->dataFile = __DIR__ . '/../../data.json';
        $this->backup = (string) file_get_contents($this->dataFile);
    }

    protected function tearDown(): void
    {
        file_put_contents($this->dataFile, $this->backup);
    }
    
    public function testApiRestGetMethod(): void
    {
        $res = handleRequest("GET", "items", null);
        self::assertIsArray($res);
        self::assertNotEmpty($res, "La liste des items ne doit pas être vide");
    }

    public function testApiRestGetById(): void
    {
        $res = handleRequest("GET", "items", 1);
        self::assertIsArray($res);
        self::assertArrayHasKey("name", $res);
        self::assertArrayHasKey("date", $res);
        self::assertArrayHasKey("role", $res);
    }

    public function testApiRestPostMethod(): void
    {
        $input = [
            "name" => "Rage",
            "date" => "11/11/1111",
            "role" => "Boomer"
        ];
        $res = handleRequest("POST", "items", "add", $input);
        self::assertIsArray($res);
        self::assertArrayHasKey("id", $res, "POST doit retourner un id");
        self::assertNotEmpty($res["id"], "L'id retourné ne doit pas être vide");

        $created = handleRequest("GET", "items", $res["id"]);
        self::assertSame("Rage", $created["name"]);
        self::assertSame("11/11/1111", $created["date"]);
        self::assertSame("Boomer", $created["role"]);
    }

    public function testApiRestPutMethod(): void
    {
        $input = [
            "name" => "Original",
            "date" => "01/01/2024",
            "role" => "Tester"
        ];
        
        $created = handleRequest("POST", "items", "add", $input);

        $id = $created["id"];

        $input = [
            "name" => "Updated",
            "date" => "11/11/2222",
            "role" => "Boomer"
        ];

        handleRequest("PUT", "items", $id, $input);

        $updated = handleRequest("GET", "items", $id);

        self::assertSame("Updated", $updated["name"]);
        self::assertSame("11/11/2222", $updated["date"]);
        self::assertSame("Boomer", $updated["role"]);
    }

    public function testApiRestDeleteMethod(): void
    {
        $created = handleRequest("POST", "items", "add", [
            "name" => "ToDelete",
            "date" => "01/01/2024",
            "role" => "Tester"
        ]);
        $id = $created["id"];

        $res = handleRequest("DELETE", "items", $id);
        self::assertIsArray($res);
        self::assertArrayHasKey("message", $res);
        self::assertStringContainsString("deleted successfully", $res["message"]);
        self::assertStringContainsString("$id", $res["message"]);

        $afterDelete = handleRequest("GET", "items", $id);
        self::assertArrayHasKey("error", $afterDelete, "L'item supprimé ne doit plus être trouvable");
    }
}