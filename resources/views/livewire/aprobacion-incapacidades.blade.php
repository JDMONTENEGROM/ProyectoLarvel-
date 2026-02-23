<div>
    @if (session()->has('message'))
        <div>{{ session('message') }}</div>
    @endif

    @if (session()->has('error'))
        <div>{{ session('error') }}</div>
    @endif

    <div>
        <input type="text" wire:model.live="search" placeholder="Buscar..." />
    </div>

    <div>
        @foreach ($requests as $request)
            <div wire:key="request-{{ $request->id }}">
                <div>
                    <strong>{{ $request->employee_name }}</strong>
                    <span>({{ $request->employee_id }})</span>
                    <span>- {{ $request->status }}</span>
                </div>

                <div>
                    <textarea wire:model.live="supervisor_comments" placeholder="Comentarios del supervisor"></textarea>
                </div>

                <div>
                    <button type="button" wire:click="aprobar({{ $request->id }})">Aprobar</button>
                    <button type="button" wire:click="rechazar({{ $request->id }})">Rechazar</button>
                </div>
            </div>
        @endforeach
    </div>

    <div>
        {{ $requests->links() }}
    </div>
</div>

