<?php

namespace Grafana\Foundation\Sandbox;

/**
 * @implements \Grafana\Foundation\Cog\Builder<\Grafana\Foundation\Sandbox\SomeStruct>
 */
class SomeStructBuilder implements \Grafana\Foundation\Cog\Builder
{
    protected \Grafana\Foundation\Sandbox\SomeStruct $internal;

    public function __construct()
    {
    	$this->internal = new \Grafana\Foundation\Sandbox\SomeStruct();
    }

    /**
     * Builds the object.
     * @return \Grafana\Foundation\Sandbox\SomeStruct
     */
    public function build()
    {
        return $this->internal;
    }

    public function asRange(): static
    {
        $this->internal->rangeFlag = true;
        $this->internal->instantFlag = false;
    
        return $this;
    }

    public function asInstant(): static
    {
        $this->internal->instantFlag = true;
        $this->internal->rangeFlag = false;
    
        return $this;
    }

}
