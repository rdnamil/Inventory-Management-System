<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['catagory'])]
class Catagory extends Model
{
    /** @use HasFactory<\Database\Factories\CatagoryFactory> */
    use HasFactory, SoftDeletes;
}
