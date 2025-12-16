<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesResources3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->string('title', 120)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->string('title', 80)->change();
        });
    }
}
