<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateFibRenGlossaryTerms extends Migration
{
    public function up()
    {
        Schema::rename('fib_ren_glossary', 'fib_ren_glossary_terms');
    }
    
    public function down()
    {
        Schema::rename('fib_ren_glossary_terms', 'fib_ren_glossary');
    }
}
