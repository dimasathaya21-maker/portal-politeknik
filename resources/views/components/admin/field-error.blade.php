@props(['name'])

@error($name)
    <span class="font-body text-body-sm text-light-secondary">{{ $message }}</span>
@enderror
