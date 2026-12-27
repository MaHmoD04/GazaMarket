@props(['checked' => []])
<fieldset>
    <legend class="label">الصلاحيات</legend>
    <div class="grid gap-2 sm:grid-cols-2">
        @foreach (\App\Support\Permissions::ALL as $key => $label)
            <label class="check-row"><input type="checkbox" name="permissions[]" value="{{ $key }}" class="check" @checked(in_array($key, $checked, true))>{{ $label }}</label>
        @endforeach
    </div>
</fieldset>
