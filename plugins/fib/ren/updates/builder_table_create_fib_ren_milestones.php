<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenMilestones extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_milestones', function($table)
        {
            $table->increments('id')->unsigned();
            $table->date('date');
            $table->string('title', 255);
            $table->text('description');
            $table->string('link', 255);
            $table->boolean('active')->default(1);
            $table->integer('order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_milestones');
    }
}
