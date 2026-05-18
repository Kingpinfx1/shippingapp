@php
$input = 'w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400
          focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all';
$label = 'block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2';
@endphp

{{-- Shipment Details --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/40">
        <h2 class="text-sm font-semibold text-slate-800">Shipment Details</h2>
    </div>
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

        <div>
            <label class="{{ $label }}">Carrier <span class="text-rose-400">*</span></label>
            <input type="text" name="carrier" value="{{ old('carrier', $shipment?->carrier) }}"
                   placeholder="e.g. DHL, FedEx, UPS" class="{{ $input }}">
            @error('carrier') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="{{ $label }}">Cost (USD) <span class="text-rose-400">*</span></label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium pointer-events-none">$</span>
                <input type="number" name="cost" value="{{ old('cost', $shipment?->cost) }}"
                       step="0.01" min="0" placeholder="0.00"
                       class="{{ $input }} pl-8">
            </div>
            @error('cost') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        @if($shipment)
        <div>
            <label class="{{ $label }}">Status <span class="text-rose-400">*</span></label>
            <select name="status" class="{{ $input }}">
                @foreach($statuses as $s)
                    <option value="{{ $s }}" @selected(old('status', $shipment->status) === $s)>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                @endforeach
            </select>
            @error('status') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>
        @endif

        <div>
            <label class="{{ $label }}">Weight (kg) <span class="text-rose-400">*</span></label>
            <input type="number" name="weight" value="{{ old('weight', $shipment?->weight) }}"
                   step="0.01" min="0.01" placeholder="0.00" class="{{ $input }}">
            @error('weight') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label class="{{ $label }}">Dimensions (cm) <span class="text-rose-400">*</span></label>
            <div class="grid grid-cols-3 sm:grid-cols-3 gap-3">
                @foreach([['length','L'],['width','W'],['height','H']] as [$field, $ph])
                <div>
                    <input type="number" name="{{ $field }}" value="{{ old($field, $shipment?->$field) }}"
                           step="0.01" min="0.01" placeholder="{{ $ph }}"
                           class="{{ $input }}">
                    @error($field) <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
                </div>
                @endforeach
            </div>
        </div>

        <div>
            <label class="{{ $label }}">Est. Delivery Date</label>
            <input type="date" name="estimated_delivery_date"
                   value="{{ old('estimated_delivery_date', $shipment?->estimated_delivery_date?->format('Y-m-d')) }}"
                   class="{{ $input }}">
            @error('estimated_delivery_date') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        @if($shipment)
        <div>
            <label class="{{ $label }}">Actual Delivery Date</label>
            <input type="date" name="actual_delivery_date"
                   value="{{ old('actual_delivery_date', $shipment?->actual_delivery_date?->format('Y-m-d')) }}"
                   class="{{ $input }}">
            @error('actual_delivery_date') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>
        @endif

        <div class="md:col-span-2">
            <label class="{{ $label }}">Description</label>
            <textarea name="description" rows="3" placeholder="Optional notes about this shipment..."
                      class="{{ $input }} resize-none">{{ old('description', $shipment?->description) }}</textarea>
            @error('description') <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

    </div>
</div>

{{-- Sender & Recipient --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @foreach([
        ['prefix' => 'sender',    'label' => 'Sender',    'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
        ['prefix' => 'recipient', 'label' => 'Recipient', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
    ] as $party)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/40 flex items-center gap-2.5">
            <div class="w-7 h-7 rounded-lg bg-violet-50 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $party['icon'] }}"/>
                </svg>
            </div>
            <h2 class="text-sm font-semibold text-slate-800">{{ $party['label'] }} Information</h2>
        </div>
        <div class="p-6 space-y-4">
            @foreach([
                ['field' => 'name',    'label' => 'Full Name'],
                ['field' => 'address', 'label' => 'Street Address'],
                ['field' => 'city',    'label' => 'City'],
                ['field' => 'state',   'label' => 'State / Province'],
                ['field' => 'zip',     'label' => 'ZIP / Postal Code'],
                ['field' => 'country', 'label' => 'Country'],
            ] as $f)
            @php $inputName = $party['prefix'] . '_' . $f['field']; @endphp
            <div>
                <label class="{{ $label }}">{{ $f['label'] }} <span class="text-rose-400">*</span></label>
                <input type="text" name="{{ $inputName }}"
                       value="{{ old($inputName, $shipment?->{$inputName}) }}"
                       class="{{ $input }}">
                @error($inputName) <p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p> @enderror
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
