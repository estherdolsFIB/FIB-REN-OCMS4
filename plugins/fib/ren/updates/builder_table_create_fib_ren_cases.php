<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenCases extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_cases', function($table)
        {
            $table->increments('id')->unsigned();
            $table->text('statement');
            $table->text('title');
            $table->text('phrase');
            $table->integer('company_id');
            $table->text('company_desc')->nullable();
            $table->text('challenges')->nullable();
            $table->text('solutions')->nullable();
            $table->text('results')->nullable();
            $table->text('url1')->nullable();
            $table->text('url2')->nullable();
            $table->text('url3')->nullable();
            $table->boolean('is_frontpage');
            $table->text('slug');
            $table->string('lang_id', 191)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->string('case_url', 200)->nullable();
            $table->integer('template');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_cases');
    }
}
