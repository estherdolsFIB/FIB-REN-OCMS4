<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenGlossary extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_glossary', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('term');
            $table->text('definition');
            $table->boolean('is_published');
            $table->integer('sort_order');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_glossary');
    }
}
