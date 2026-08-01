<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;

use Spatie\Permission\Models\Permission;



class PermissionCat extends Model

{

    protected $table = 'permission_cats';
    protected $guarded = [ "id" ];

    public $timestamps = false;



    public function permissions()

    {

        return $this->hasMany('Spatie\Permission\Models\Permission', 'category_id');

    }

}