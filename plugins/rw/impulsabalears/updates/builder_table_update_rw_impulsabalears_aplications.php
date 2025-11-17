<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplications extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->text('short_description')->after('slug');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->dropColumn('short_description');
        });
    }
}
