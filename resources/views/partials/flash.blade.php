@if(session('status'))
    <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
        <div class="bg-green-100 border border-green-200 text-green-800 p-3 rounded">
            {{ session('status') }}
        </div>
    </div>
@endif
