<?php

use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Flux\Flux;

new class extends Component
{
    // Properti input form
    public $name = '';
    public $description = '';

    // Aturan Validasi
    protected $rules = [
        'name' => 'required|min:3|unique:categories,name',
        'description' => 'nullable|string',
    ];

    // Mengambil data kategori untuk tabel
    public function with(): array
    {
        return [
            'categories' => Category::latest()->get()
        ];
    }

    // Fungsi menyimpan data ke database
    public function store()
    {
        $this->validate();

        Category::create([
            'name' => trim($this->name),
            'slug' => Str::slug($this->name),
            'description' => $this->description,
        ]);

        // Reset form input setelah sukses
        $this->reset(['name', 'description']);

        // Tutup modal secara otomatis
        $this->dispatch('modal-close', name: 'add-category-modal');

        // Munculkan notifikasi sukses bawaan Flux
        Flux::toast(type: 'success', heading: 'Berhasil', text: 'Kategori baru berhasil ditambahkan.');
    }
};
?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">Category</h1>
            <p class="text-sm text-zinc-500 dark:text-zinc-400">Manage your categories</p>
        </div>

        <flux:modal.trigger name="add-category-modal">
            <flux:button variant="filled" class="bg-zinc-900 hover:bg-zinc-800 text-white cursor-pointer">
                <flux:icon icon="plus" class="mr-2.5" /> Add Category
            </flux:button>
        </flux:modal.trigger>
    </div>

    <flux:modal name="add-category-modal" class="md:w-[28rem] space-y-6">
        <div>
            <flux:heading size="lg">Tambah Kategori Baru</flux:heading>
            <flux:subheading>Silakan isi informasi kategori di bawah ini.</flux:subheading>
        </div>

        <form wire:submit.prevent="store" class="space-y-4">
            <flux:input 
                label="Name" 
                wire:model="name" 
                placeholder="Contoh: Novel, Komik" 
                required 
            />

            <flux:textarea 
                label="Description" 
                wire:model="description" 
                placeholder="Deskripsi singkat mengenai kategori ini..." 
            />

            <div class="flex justify-end gap-2 pt-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                
                <flux:button type="submit" variant="filled" class="bg-indigo-600 hover:bg-indigo-700 text-white">
                    Simpan Kategori
                </flux:button>
            </div>
        </form>
    </flux:modal>

    <div class="overflow-hidden bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-800/50 border-b border-zinc-200 dark:border-zinc-700">
                    <th class="p-4 font-semibold text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Name</th>
                    <th class="p-4 font-semibold text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Description</th>
                    <th class="p-4 font-semibold text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Created At</th>
                    <th class="p-4 font-semibold text-xs text-zinc-500 dark:text-zinc-400 uppercase tracking-wider w-16"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse($categories as $category)
                    <tr class="hover:bg-zinc-50/50 dark:hover:bg-zinc-800/30 transition-colors">
                        <td class="p-4 text-sm font-medium text-zinc-900 dark:text-white capitalize">{{ $category->name }}</td>
                        <td class="p-4 text-sm text-zinc-500 dark:text-zinc-400">{{ $category->description ?? '-' }}</td>
                        <td class="p-4 text-sm text-zinc-500 dark:text-zinc-400">{{ $category->created_at ? $category->created_at->diffForHumans() : '-' }}</td>
                        <td class="p-4 text-sm text-right">
                            <flux:dropdown>
                                <flux:button variant="ghost" icon="ellipsis-horizontal" size="sm" />
                                <flux:menu>
                                    <flux:menu.item icon="pencil-square">Edit</flux:menu.item>
                                    <flux:menu.item icon="trash" variant="danger">Hapus</flux:menu.item>
                                </flux:menu>
                            </flux:dropdown>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-12 text-sm text-center text-zinc-400 dark:text-zinc-500 italic">
                            Belum ada data kategori. Klik Add Category untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>