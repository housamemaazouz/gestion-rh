@foreach (['success' => 'alert-success', 'error' => 'alert-error', 'warning' => 'alert-warning'] as $key => $class)
    @if (session($key))
        <div class="alert {{ $class }}" data-flash role="status">
            <strong>{{ $key === 'success' ? 'Terminé' : ($key === 'error' ? 'Action impossible' : 'Attention') }}</strong>
            <span>{{ session($key) }}</span>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Vérifiez le formulaire</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
