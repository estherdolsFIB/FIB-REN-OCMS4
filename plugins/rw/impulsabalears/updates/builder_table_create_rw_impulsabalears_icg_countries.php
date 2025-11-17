<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIcgCountries extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_icg_countries', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('country_code');
            $table->string('country_desc');
            $table->primary(['country_code']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_icg_countries');
    }
}
