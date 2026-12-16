<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'tbl_members';      // table name
    protected $primaryKey = 'member_id';   // primary key column
    public $incrementing = true;           // false for non auto-increment keys
    protected $keyType = 'int';            // 'string' for uuid or code keys
    public $timestamps = false;            // table has no created_at / updated_at

    protected $fillable = ['full_name', 'email_address'];
}
