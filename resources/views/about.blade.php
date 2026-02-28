<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Biodata Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="space-y-4">
                        <p><strong>Nama:</strong> Naufal Khalifanny Andriyanto</p>
                        <p><strong>NIM:</strong> 20230140067</p>
                        <p><strong>Prodi:</strong> Teknologi Informasi</p>
                        <p><strong>Hobi:</strong> Bis bisan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>