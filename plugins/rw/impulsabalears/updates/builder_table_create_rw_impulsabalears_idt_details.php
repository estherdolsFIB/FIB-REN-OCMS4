<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtDetails extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('nuts')->nullable();
            $table->integer('level')->nullable();
            $table->string('code_idt')->nullable();
            $table->string('desc_idt')->nullable();
            $table->double('current_score', 10, 0)->nullable();
            $table->double('previous_socre', 10, 0)->nullable();
            $table->integer('current_position')->nullable();
            $table->integer('previous_position')->nullable();
            $table->double('current_performance', 10, 0)->nullable();
            $table->integer('order_radar')->nullable();
            $table->string('set_section')->nullable();
            $table->string('set_code')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_details');
    }
}
