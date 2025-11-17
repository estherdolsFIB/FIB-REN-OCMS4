<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeSlides2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_home_slides', function($table)
        {
            $table->string('page')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_home_slides', function($table)
        {
            $table->dropColumn('page');
        });
    }
}
