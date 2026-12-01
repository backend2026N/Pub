<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Http\Controllers\BonusTestController;
use Illuminate\Testing\Exceptions\InvalidArgumentException;

class DiscountTest extends TestCase {

    public function test_calculate_rabbat_successfully() {

        $bonusCtrl = new BonusTestController();

        $price = $bonusCtrl->calculateRabbat( 1000, 20 );

        $this->assertEquals( 800, $price );
    }

    public function test_it_throws_invalid_argument_exception() {

        $bonusCtrl = new BonusTestController();

        $this->expectException( InvalidArgumentException::class );

        $bonusCtrl->calculateRabbat( 1000, 110 );
    }
}
