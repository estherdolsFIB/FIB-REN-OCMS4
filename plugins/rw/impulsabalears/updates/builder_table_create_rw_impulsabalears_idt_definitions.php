<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtDefinitions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_definitions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('code');
            $table->string('desc');
            $table->text('definition')->nullable();
            $table->primary(['code']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_definitions');
    }
}
