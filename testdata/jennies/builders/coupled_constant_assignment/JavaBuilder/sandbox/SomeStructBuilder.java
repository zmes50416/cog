package sandbox;


public class SomeStructBuilder implements cog.Builder<SomeStruct> {
    protected final SomeStruct internal;
    
    public SomeStructBuilder() {
        this.internal = new SomeStruct();
    }
    public SomeStructBuilder asRange() {
        this.internal.rangeFlag = true;
        this.internal.instantFlag = false;
        return this;
    }
    
    public SomeStructBuilder asInstant() {
        this.internal.instantFlag = true;
        this.internal.rangeFlag = false;
        return this;
    }
    public SomeStruct build() {
        return this.internal;
    }
}
