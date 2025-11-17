<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTalentShortages extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_talent_shortages', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('type');
            $table->integer('segment');
            $table->decimal('year1_total', 18, 8);
            $table->decimal('year1_busy', 18, 8);
            $table->decimal('year1_rest', 18, 8);
            $table->decimal('year2_total', 18, 8);
            $table->decimal('year2_busy', 18, 8);
            $table->decimal('year2_rest', 18, 8);
            $table->decimal('year3_total', 18, 8);
            $table->decimal('year3_busy', 18, 8);
            $table->decimal('year3_rest', 18, 8);
            $table->decimal('year4_total', 18, 8);
            $table->decimal('year4_busy', 18, 8);
            $table->decimal('year4_rest', 18, 8);
            $table->decimal('year5_total', 18, 8);
            $table->decimal('year5_busy', 18, 8);
            $table->decimal('year5_rest', 18, 8);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_talent_shortages');
    }
}
