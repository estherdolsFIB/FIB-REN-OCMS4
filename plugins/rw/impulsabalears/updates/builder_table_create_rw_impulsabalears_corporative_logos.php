<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsCorporativeLogos extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_corporative_logos', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned(); 
            $table->string('name')->nullable();
            $table->integer('sort_order')->default(0);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_corporative_logos');
    }
}