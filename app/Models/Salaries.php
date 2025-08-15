<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salaries extends Model
{
    use HasFactory;

    protected $table = 'salaries';

    protected $fillable = [
           'name',
           'email',
           'currency',
           'local_salary',
           'euro_salary',
           'commission',
           'display_salary',
        ];
}
