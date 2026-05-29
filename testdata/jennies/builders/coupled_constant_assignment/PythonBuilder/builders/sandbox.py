import typing
from ..cog import builder as cogbuilder
from ..models import sandbox


class SomeStruct(cogbuilder.Builder[sandbox.SomeStruct]):
    _internal: sandbox.SomeStruct

    def __init__(self) -> None:
        self._internal = sandbox.SomeStruct()

    def build(self) -> sandbox.SomeStruct:
        """
        Builds the object.
        """
        return self._internal    
    
    def as_range(self) -> typing.Self:    
        self._internal.range_flag = True    
        self._internal.instant_flag = False
    
        return self
    
    def as_instant(self) -> typing.Self:    
        self._internal.instant_flag = True    
        self._internal.range_flag = False
    
        return self
    
