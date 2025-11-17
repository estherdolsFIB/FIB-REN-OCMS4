<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsPdfs extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_pdfs', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('key');
            $table->text('name');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_pdfs');
    }
}
