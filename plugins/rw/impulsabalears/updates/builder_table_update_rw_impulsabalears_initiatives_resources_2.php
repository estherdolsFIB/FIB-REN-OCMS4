<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesResources2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->string('image', 80)->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->string('image', 80)->nullable(false)->change();
        });
    }
}
