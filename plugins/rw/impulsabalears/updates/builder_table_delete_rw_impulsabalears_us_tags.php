<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteRwImpulsabalearsUsTags extends Migration
{
    public function up()
    {
        Schema::dropIfExists('rw_impulsabalears_us_tags');
    }
    
    public function down()
    {
        Schema::create('rw_impulsabalears_us_tags', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name', 191);
            $table->text('content');
            $table->integer('sort_order')->default(1);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
