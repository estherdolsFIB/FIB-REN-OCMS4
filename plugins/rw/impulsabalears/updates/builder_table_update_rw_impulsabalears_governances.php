<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsGovernances extends Migration
{
    public function up()
    {
        Schema::rename('rw_impulsabalears_governance', 'rw_impulsabalears_governances');
    }
    
    public function down()
    {
        Schema::rename('rw_impulsabalears_governances', 'rw_impulsabalears_governance');
    }
}
