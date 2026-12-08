<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Drink;
use App\Models\Type;
use App\Models\Package;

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
        //$response->dump();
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

    public function test_create_new_drink_successfully() {

        $payload = $this->createTestDrink( false );
        $response = $this->postJson( "api/drinks", $payload );

        $response->assertCreated();
        //$response->dump();
        $this->assertDatabaseHas( "drinks", [

            "name" => "Rumos tea",
        ]);
    }

    public function test_update_drink_data_successfully() {

        $drink = $this->createTestDrink();
        $updateDrink = $this->modifyDrink( $drink );
        $response = $this->putJson( "/api/drinks/{$drink->id}", $updateDrink );

        $response->assertOk();
        $this->assertDatabaseHas( "drinks", [
            "name" => "Rumos tea",
            "type_id" => $updateDrink[ "type_id" ],
        ]);

    }

    public function test_try_update_drink_with_not_exists_id() {

        $payload = $this->createTestDrink( false );
        $response = $this->putJson( "/api/drinks/{50}", $payload );

        $response->assertNotFound();
        $this->assertDatabaseCount( "drinks", 0 );
    }

    public function test_delete_drink_data_sussesfully() {

        $drink = $this->createTestDrink( true );
        $response = $this->deleteJson( "/api/drinks/{$drink->id}");

        $response->assertOk();
        $this->assertDatabaseCount( "drinks", 0 );
    }

    private function createTestDrink( bool $persist = true ): Drink|array {

        if( $persist ) {

            return Drink::factory()->create([

                "name" => "Rumos tea",
                "amount" => 15,
                "price" => 100,
            ]);
        }

        $type = Type::factory()->create();
        $package = Package::factory()->create();

        return [

            "name" => "Rumos tea",
            "amount" => 15,
            "price" => 200,
            "type" => $type->type,
            "package" => $package->package,
        ];
    }

    private function modifyDrink( Drink $drink ) {

        $type = Type::factory()->create([ "type" => "Kotyvalék" ]);

        return [

            "name" => $drink->name,
            "amount" => $drink->amount,
            "price" => $drink->price,
            "type" => $type->type,
            "package" => $drink->package->package,
            "type_id" => $type->id,
        ];
    }
}
