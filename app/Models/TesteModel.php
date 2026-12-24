<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TesteModel extends Model
{
    // relating the table with protected
    protected $table = 'products';

    // defining an id if your column name is different
    protected $primaryKey = 'id';

    // defining auto_increment in id column
    public $incrementing = false;

    // defining type of primaryKey
    protected $keyType = 'string';

    // defining timestamps
    public $timestamps = false;

    // defining dateformat
    protected $dateFormat = 'Y-m-d H:i:s'; // brazillian format

    // defining the model connection with different bases
    protected $connection = 'mysql_new';
}
