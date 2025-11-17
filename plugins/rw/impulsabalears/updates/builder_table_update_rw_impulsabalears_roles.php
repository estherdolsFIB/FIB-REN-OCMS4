<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsRoles extends Migration
{
    public function up()
    {
        Schema::rename('rw_impulsabalears_rols', 'rw_impulsabalears_roles');
    }
    
    public function down()
    {
        Schema::rename('rw_impulsabalears_roles', 'rw_impulsabalears_rols');
    }
}
