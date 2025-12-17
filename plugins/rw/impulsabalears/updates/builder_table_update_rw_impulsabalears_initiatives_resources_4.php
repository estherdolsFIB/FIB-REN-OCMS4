<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesResources4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->string('image_title', 80)->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_resources', function($table)
        {
            $table->dropColumn('image_title');
        });
    }
}
