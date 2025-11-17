<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsIdtSets extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_idt_sets', function($table)
        {
            $table->engine = 'InnoDB';
            $table->string('set_code');
            $table->string('set_code_sel');
            $table->string('set_desc');
            $table->string('set_group')->nullable();
            $table->string('set_desc_detail')->default('null');
            $table->primary(['set_code']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_idt_sets');
    }
}
