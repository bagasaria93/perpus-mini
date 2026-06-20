@if (session('sukses'))
    <div x-data="{ tampil: true }" x-show="tampil" x-transition
         class="mb-4 flex items-center justify-between p-4 text-green-800 bg-green-100 rounded-lg border border-green-200">
        <span>{{ session('sukses') }}</span>
        <button @click="tampil = false" class="ml-4 text-green-600 hover:text-green-800">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif

@if (session('gagal'))
    <div x-data="{ tampil: true }" x-show="tampil" x-transition
         class="mb-4 flex items-center justify-between p-4 text-red-800 bg-red-100 rounded-lg border border-red-200">
        <span>{{ session('gagal') }}</span>
        <button @click="tampil = false" class="ml-4 text-red-600 hover:text-red-800">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414 1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
        </button>
    </div>
@endif
