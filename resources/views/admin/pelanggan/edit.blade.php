@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
<div class="pagetitle">
    <h1>Edit Pelanggan</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.pelanggan.index') }}">Data Pelanggan</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Edit Pelanggan</h5>

                    {{-- Include the form partial --}}
                    <form action="{{ route('admin.pelanggan.update', $pelanggan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.pelanggan._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
