<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTalentSankeyDetails extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_talent_sankey_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('sankey_id');
            $table->integer('num_sankey')->nullable();
            $table->integer('demand');
            $table->integer('offer');
            $table->decimal('value', 18, 10);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_talent_sankey_details');
    }
}
