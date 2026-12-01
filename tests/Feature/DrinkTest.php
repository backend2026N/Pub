<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Drink;

class DrinkTest extends TestCase {
    
    use RefreshDatabase;

    public function test_return_drinks_resource_collection_successfully() {

        $drinks = Drink::factory()->count( 3 )->create();
        $response = $this->getJson( "api/drinks" );

        $response->assertOk();
        $this->assertDatabaseHas( "drinks", [
            "id" => $drinks[ 0 ]->id,
            "name" => $drinks[ 0 ]->name,
        ]);

        $this->assertDatabaseCount( "drinks", 3 );
        $response->assertJsonCount( 3, "data" );
        $response->assertJsonStructure([
            "data" => [
                "*" => [
                    "id",
                    "name",
                    "amount",
                    "price",
                    "type",
                    "package",
                ]
            ],
        ]);
    }

    public function test_return_single_drink_successfully() {

        $drink = Drink::factory()->create();
        $response = $this->getJson( "api/drinks/{$drink->id}" );

        $response->assertOk();
        $this->assertDatabaseHas( "drinks", [
            "id" => $drink->id,
            "name" => $drink->name,
        ]);
        $response->assertJsonCount( 6, "data" );
        $response->dump();
        $response->assertJsonStructure([
            "data" => [
                "id",
                "name",
                "amount",
                "price",
                "type",
                "package",
            ],
        ]);
    }
}
