@php
$class ??= null;
$name ??= '';
$accept ??= '.txt';
@endphp

<div @class(['form-group', $class])>
        <input class="form-control @error($name) is-invalid @enderror" type="file" name="{{$name}}" accept="{{$accept}}" required>
    @error($name)
        <div class="invalid-feedback">
            {{$message}}
        </div>
    @enderror
</div>