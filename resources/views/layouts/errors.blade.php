@if($errors->any())
    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl">

        <h3 class="text-sm font-bold text-rose-800 mb-2">
            Please correct the following errors:
        </h3>

        <ul class="list-disc pl-5 space-y-1 text-sm text-rose-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif