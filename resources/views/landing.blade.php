@extends('layouts.landing')

@section('content')

    {{-- =====================================================
         NAVBAR
         ===================================================== --}}
    @include('partials.navbar')


    {{-- =====================================================
         HALAMAN MAINTENANCE SAIL & HUNT
         ===================================================== --}}
    <main class="announcement-page">

        <section class="announcement-section">

            <div class="announcement-container">

                <img
                    src="{{ asset('assets/images/maintenance-sail-hunt.png') }}"
                    alt="Informasi Maintenance Sail & Hunt Chapter I"
                    class="announcement-image"
                >

            </div>

        </section>

    </main>


    {{-- =====================================================
         FOOTER
         ===================================================== --}}
    @include('partials.footer')

@endsection
