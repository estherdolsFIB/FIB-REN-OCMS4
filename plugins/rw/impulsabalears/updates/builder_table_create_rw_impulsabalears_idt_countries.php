<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtCountries extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_countries', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('country_code');
            $table->string('country_desc');
            $table->integer('order')->nullable();
            $table->primary(['country_code']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_countries');
    }
}
