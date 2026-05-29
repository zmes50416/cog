import * as cog from '../cog';
import * as sandbox from '../sandbox';

export class SomeStructBuilder implements cog.Builder<sandbox.SomeStruct> {
    protected readonly internal: sandbox.SomeStruct;

    constructor() {
        this.internal = sandbox.defaultSomeStruct();
    }

    /**
     * Builds the object.
     */
    build(): sandbox.SomeStruct {
        return this.internal;
    }

    asRange(): this {
        this.internal.rangeFlag = true;
        this.internal.instantFlag = false;
        return this;
    }

    asInstant(): this {
        this.internal.instantFlag = true;
        this.internal.rangeFlag = false;
        return this;
    }
}

