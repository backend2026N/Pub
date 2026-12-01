<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Testing\Exceptions\InvalidArgumentException;

class BonusTestController extends Controller {
    
    public function calculateRabbat( int $origPrice, int $rabbat ) {

        if( $rabbat < 0 || $rabbat > 100 ) {

            throw new InvalidArgumentException( "A kedvezmény értéke nem megfelelő" );

        }

        return $origPrice - ( $origPrice * ( $rabbat / 100 ));
    }
}
