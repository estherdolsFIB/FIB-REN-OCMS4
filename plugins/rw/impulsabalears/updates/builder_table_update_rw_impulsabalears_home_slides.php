<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeSlides extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_home_slides', function($table)
        {
            $table->boolean('is_active')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_home_slides', function($table)
        {
            $table->dropColumn('is_active');
        });
    }
}
