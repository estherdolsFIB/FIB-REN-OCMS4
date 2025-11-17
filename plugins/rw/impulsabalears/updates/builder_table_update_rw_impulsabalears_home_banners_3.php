<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeBanners3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_home_banners', function($table)
        {
            $table->integer('sort_order')->default(0)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_home_banners', function($table)
        {
            $table->integer('sort_order')->default(null)->change();
        });
    }
}
