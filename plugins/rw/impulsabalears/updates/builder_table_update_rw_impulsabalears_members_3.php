<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMembers3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->integer('role_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_members', function($table)
        {
            $table->dropColumn('role_id');
        });
    }
}
