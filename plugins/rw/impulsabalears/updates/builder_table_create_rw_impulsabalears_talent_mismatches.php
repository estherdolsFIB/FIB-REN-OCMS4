<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTalentMismatches extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_talent_mismatches', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('sankey_id');
            $table->integer('num_sankey')->nullable();
            $table->decimal('year1_over', 18, 10);
            $table->decimal('year1_under', 18, 10);
            $table->decimal('year1_total', 18, 10);
            $table->decimal('year2_over', 18, 10);
            $table->decimal('year2_under', 18, 10);
            $table->decimal('year2_total', 18, 10);
            $table->decimal('year3_over', 18, 10);
            $table->decimal('year3_under', 18, 10);
            $table->decimal('year3_total', 18, 10);
            $table->decimal('year4_over', 18, 10);
            $table->decimal('year4_under', 18, 10);
            $table->decimal('year4_total', 18, 10);
            $table->decimal('year5_over', 18, 10);
            $table->decimal('year5_under', 18, 10);
            $table->decimal('year5_total', 18, 10);
            $table->string('name_sankey', 191);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_talent_mismatches');
    }
}
