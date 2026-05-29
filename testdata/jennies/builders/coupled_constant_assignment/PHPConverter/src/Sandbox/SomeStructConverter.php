<?php

namespace Grafana\Foundation\Sandbox;

final class SomeStructConverter
{
    public static function convert(\Grafana\Foundation\Sandbox\SomeStruct $input): string
    {
        
        $calls = [
            '(new \Grafana\Foundation\Sandbox\SomeStructBuilder())',
        ];
            if ($input->rangeFlag !== null && $input->rangeFlag === true) {
    
        
    $buffer = 'asRange(';
    $buffer .= ')';

    $calls[] = $buffer;
    
    
    }
            if ($input->instantFlag !== null && $input->instantFlag === true) {
    
        
    $buffer = 'asInstant(';
    $buffer .= ')';

    $calls[] = $buffer;
    
    
    }

        return \implode("\n\t->", $calls);
    }
}

