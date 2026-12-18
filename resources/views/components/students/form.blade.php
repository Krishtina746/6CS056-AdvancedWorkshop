
@props(['student'])

<div>
    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $student->name) }}" required
           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
    @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $student->email) }}" required
           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
    @error('email')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">Phone</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $student->phone) }}" required
           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
    @error('phone')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="address" class="mb-1 block text-sm font-medium text-gray-700">Address</label>
    <textarea id="address" name="address"
              class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('address', $student->address) }}</textarea>
    @error('address')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="date_of_birth" class="mb-1 block text-sm font-medium text-gray-700">Date of Birth</label>
    <input type="date" id="date_of_birth" name="date_of_birth"
           value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
           class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
    @error('date_of_birth')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
