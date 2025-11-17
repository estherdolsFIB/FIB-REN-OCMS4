<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplications2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->boolean('is_new')->default(0)->after('is_patrono');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->dropColumn('is_new');
        });
    }
}
