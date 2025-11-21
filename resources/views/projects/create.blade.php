<x-app-layout>

    <h1 class="text-2xl font-bold mb-4">Novi projekt</h1>

    <form method="POST" action="{{ route('projects.store') }}">
        @csrf

        <label>Naziv projekta</label>
        <input type="text" name="name" class="border p-2 w-full">

        <label>Opis</label>
        <textarea name="description" class="border p-2 w-full"></textarea>

        <label>Cijena</label>
        <input type="number" name="price" class="border p-2 w-full">

        <label>Obavljeni poslovi</label>
        <textarea name="completed_tasks" class="border p-2 w-full"></textarea>

        <label>Datum početka</label>
        <input type="date" name="start_date" class="border p-2 w-full">

        <label>Datum završetka</label>
        <input type="date" name="end_date" class="border p-2 w-full">

        <label>Članovi tima</label>
        <select name="members[]" multiple class="border p-2 w-full">
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <button class="bg-blue-500 text-white px-4 py-2 mt-4 rounded">
            Spremi
        </button>
    </form>
    @if ($errors->any())
        <div class="bg-red-200 text-red-800 p-3 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


</x-app-layout>
