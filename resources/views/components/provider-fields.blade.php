@props(['provider' => null])
<div>
    <label for="vehicle_type" class="label">وسيلة التوصيل</label>
    <select id="vehicle_type" name="vehicle_type" class="input" required>
        <option value="">اختر</option>
        @foreach (\App\Models\DeliveryProvider::VEHICLES as $vehicle)
            <option @selected(old('vehicle_type', $provider?->vehicle_type) === $vehicle)>{{ $vehicle }}</option>
        @endforeach
    </select>
    @error('vehicle_type')<p class="error">{{ $message }}</p>@enderror
</div>
<x-field name="delivery_price" label="سعر التوصيلة (₪)" type="number" min="1" max="1000" step="0.5" :value="$provider?->delivery_price" required />
<fieldset class="sm:col-span-2">
    <legend class="label">مناطق العمل</legend>
    <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
        @foreach (\App\Support\Cities::ALL as $key => $city)
            <label class="check-row"><input type="checkbox" name="areas[]" value="{{ $key }}" class="check" @checked(in_array($key, old('areas', $provider?->areas() ?? []), true))>{{ $city }}</label>
        @endforeach
    </div>
    @error('areas')<p class="error">{{ $message }}</p>@enderror
</fieldset>
