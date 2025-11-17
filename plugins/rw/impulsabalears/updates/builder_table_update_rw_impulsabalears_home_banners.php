<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsHomeBanners extends Migration
{
    public function up()
    {
        Schema::rename('rw_impulsabalears_banners_home', 'rw_impulsabalears_home_banners');
    }
    
    public function down()
    {
        Schema::rename('rw_impulsabalears_home_banners', 'rw_impulsabalears_banners_home');
    }
}
