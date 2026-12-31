@props([
    'prefix',
    'bag',
    'includePassword' => true,
    'includeEmail' => false,
    'passwordLabel' => '(6 to 100 characters)',
    'passwordMaxlength' => 100,
])

<x-admin.field name="name" label="Name" id="{{ $prefix }}-name" bag="{{ $bag }}" placeholder="Full name"
    :maxlength="250" />

@if ($includeEmail)
    <x-admin.field name="email" label="Email" type="email" id="{{ $prefix }}-email" bag="{{ $bag }}"
        placeholder="name@example.com" maxlength="255" />
@endif

<x-admin.field name="phone" label="Phone" id="{{ $prefix }}-phone" bag="{{ $bag }}"
    placeholder="e.g. 09123456789" :maxlength="12" :digits="true" hint="(Maximum 12 digits number)" />

@if ($includePassword)
    <x-admin.password-field id="{{ $prefix }}-password" bag="{{ $bag }}" :label="$passwordLabel"
        :maxlength="$passwordMaxlength" />
@endif
