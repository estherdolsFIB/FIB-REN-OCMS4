<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenStaticTexts extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_static_texts', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('key');
            $table->text('content');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_static_texts');
    }
}