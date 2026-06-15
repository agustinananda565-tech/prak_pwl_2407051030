@extends('layouts.app')

@section('title', '500 Internal Server Error')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200 text-xl font-bold text-gray-800">
                    500 Internal Server Error
                </div>
                <div class="p-6 text-gray-900">
                    <p>Terjadi kesalahan pada server.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
