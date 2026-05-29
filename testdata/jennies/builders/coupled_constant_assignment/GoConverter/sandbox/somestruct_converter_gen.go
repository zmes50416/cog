package sandbox



import (
	"strings"
)

// SomeStructConverter accepts a `SomeStruct` object and generates the Go code to build this object using builders.
func SomeStructConverter(input SomeStruct) string {
    calls := []string{
    `sandbox.NewSomeStructBuilder()`,
    }
    var buffer strings.Builder
        if input.RangeFlag != nil && *input.RangeFlag == true {
        
    buffer.WriteString(`AsRange(`)
    buffer.WriteString(")")

    calls = append(calls, buffer.String())
    buffer.Reset()
    
    }
        if input.InstantFlag != nil && *input.InstantFlag == true {
        
    buffer.WriteString(`AsInstant(`)
    buffer.WriteString(")")

    calls = append(calls, buffer.String())
    buffer.Reset()
    
    }

    return strings.Join(calls, ".\t\n")
}
