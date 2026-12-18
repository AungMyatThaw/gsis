@props(['prefix', 'bag', 'includePassword' => true, 'includeEmail' => false])

<x-admin.field name="name" label="Name" id="{{ $prefix }}-email" bag="{{ $bag }}" placeholder="Full name"
    :maxlength="250" />

@if ($includeEmail)
    <x-admin.field name="email" label="Email" type="email" id="{{ $prefix }}-email" bag="{{ $bag }}"
        placeholder="name@example.com" maxlength="255" />
@endif

<x-admin.field name="phone" label="Phone" id="{{ $prefix }}-phone" bag="{{ $bag }}"
    placeholder="e.g. 09123456789" :maxlength="15" :digits="true" />

@if ($includePassword)
    <x-admin.password-field id="{{ $prefix }}-password" bag="{{ $bag }}" :maxlength="100" />
@endif
