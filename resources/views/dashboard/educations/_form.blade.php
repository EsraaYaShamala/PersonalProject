<div class="mt-4">
    <x-input-label for="collage" :value="__('Collage')" />
    <x-text-input id="collage" class="block mt-1 w-full" type="text" name="collage" :value="old('collage', $education->collage)" required
        autofocus autocomplete="collage" />
    <x-input-error :messages="$errors->get('collage')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="degree" :value="__('Degree')" />
    <x-text-input id="degree" class="block mt-1 w-full" type="text" name="degree" :value="old('degree', $education->degree)" required
        autofocus autocomplete="degree" />
    <x-input-error :messages="$errors->get('degree')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="location" :value="__('Location')" />
    <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location', $education->location)" required
        autofocus autocomplete="location" />
    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="start_date" :value="__('Start Date')" />
    <x-text-input id="start_date" class="block mt-1 w-full" type="date" name="start_date" :value="old('start_date', $education->start_date)" required
        autofocus autocomplete="start_date" />
    <x-input-error :messages="$errors->get('start_date')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="end_date" :value="__('End Date')" />
    <x-text-input id="end_date" class="block mt-1 w-full" type="date" name="end_date" :value="old('end_date', $education->end_date)" required
        autofocus autocomplete="end_date" />
    <x-input-error :messages="$errors->get('end_date')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label for="description" :value="__('Description')" />
    <x-textarea id="description" class="block mt-1 w-full" type="text" name="description" rows=5 required autofocus
        autocomplete="description">{{ old('description', $education->description) }}</x-textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
<button class="mt-4 bg-green-600 text-white text-lg  rounded-md px-4 py-1 hover:bg-green-700 duration-300"
    type="submit">Save</button>
