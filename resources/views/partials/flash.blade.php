@if (session('status'))
    <div class="flash">{{ session('status') }}</div>
@endif
@if ($errors->any())
    <div class="flash error">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif