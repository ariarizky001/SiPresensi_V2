{{-- resources/views/admin/position.blade.php --}}
@extends('layouts.app')
@section('content')
<div class="flex items-center justify-between">
    <h2 class="text-xl font-semibold leading-tight text-gray-800">
        {{ __("Lokasi Kantor") }}
    </h2>
    <button class="btn btn-primary btn-sm" onclick="document.getElementById('create_modal').showModal()">
        Tambah Data
    </button>
</div>

<div class="container mx-auto px-5 pt-5">
    <div class="w-full overflow-x-auto rounded-md bg-slate-200 px-10">
        <table id="tabelPresensi" class="table mb-4 w-full border-collapse items-center border-gray-200 align-top dark:border-white/40">
            <thead class="text-sm text-gray-800 dark:text-gray-300">
                <tr>
                    <th></th>
                    <th>Kota</th>
                    <th>Alamat</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Is Used?</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lokasiKantor as $value => $item)
                    <tr class="hover">
                        <td class="font-bold">{{ $lokasiKantor->firstItem() + $value }}</td>
                        <td class="text-slate-500 dark:text-slate-300">{{ $item->kota }}</td>
                        <td class="text-slate-500 dark:text-slate-300">{{ $item->alamat }}</td>
                        <td class="text-slate-500 dark:text-slate-300">{{ $item->latitude }}</td>
                        <td class="text-slate-500 dark:text-slate-300">{{ $item->longitude }}</td>
                        <td class="text-slate-500 dark:text-slate-300">
                            @if ($item->is_used)
                                <i class="ri-checkbox-circle-fill text-lg text-success"></i>
                            @else
                                <i class="ri-close-circle-fill text-lg text-error"></i>
                            @endif
                        </td>
                        <td class="space-x-1">
                            <button class="btn btn-warning btn-sm" onclick="return edit_button('{{ $item->id }}')">
                                <i class="ri-pencil-fill"></i>
                            </button>
                            <button class="btn btn-error btn-sm" onclick="return delete_button('{{ $item->id }}', '{{ $item->nama }}')">
                                <i class="ri-delete-bin-line"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mx-3 mb-5">
            {{ $lokasiKantor->links() }}
        </div>
    </div>
</div>
@endsection
