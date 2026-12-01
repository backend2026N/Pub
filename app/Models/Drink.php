<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Drink extends Model {
    
    use HasFactory;
    
    protected $fillable = [
        "name",
        "amount",
        "price",
        "type_id",
        "package_id",
    ];

    public function package() {

        return $this->belongsTo( Package::class );
    }

    public function type() {

        return $this->belongsTo( Type::class );
    }
}
