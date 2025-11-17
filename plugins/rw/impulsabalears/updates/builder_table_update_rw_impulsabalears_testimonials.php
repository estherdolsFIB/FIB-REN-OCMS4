<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsTestimonials extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_testimonials', function($table)
        {
            $table->boolean('is_slide')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_testimonials', function($table)
        {
            $table->dropColumn('is_slide');
        });
    }
}