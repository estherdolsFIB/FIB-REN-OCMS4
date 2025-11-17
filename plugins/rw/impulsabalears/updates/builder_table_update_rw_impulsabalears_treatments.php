<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsTreatments extends Migration
{
    public function up()
    {
        Schema::rename('rw_impulsabalears_treatment', 'rw_impulsabalears_treatments');
    }
    
    public function down()
    {
        Schema::rename('rw_impulsabalears_treatments', 'rw_impulsabalears_treatment');
    }
}
