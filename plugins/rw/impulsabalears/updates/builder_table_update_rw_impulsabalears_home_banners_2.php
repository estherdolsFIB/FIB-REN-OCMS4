<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeBanners2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_home_banners', function($table)
        {
            $table->integer('sort_order');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_home_banners', function($table)
        {
            $table->dropColumn('sort_order');
        });
    }
}
