@extends('layouts.app')

@section('title', 'Edit Daya & Tarif')

@section('content')
<div class="pagetitle">
    <h1>Edit Daya & Tarif</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.daya.index') }}">Daya & Tarif</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Form Edit Data</h5>
                    <form action="{{ route('admin.daya.update', $daya->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.daya._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
