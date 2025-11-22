<div>
    <input type="text" wire:model="newTask" placeholder="Tugas baru..." />
    <button wire:click="addTask">Tambah</button>

    <ul>
        @foreach($tasks as $index => $task)
            <li>
                {{ $task }}
                <button wire:click="removeTask({{ $index }})">Hapus</button>
            </li>
        @endforeach
    </ul>
</div>
